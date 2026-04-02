<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use App\Models\GoogleReCaptcha;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\UsersOtp;
use App\Jobs\SendLoginOtpJob;
use App\Mail\ForgotPasswordOtpMail;
use Exception;

class LoginController extends Controller
{
    /**
     * Show the application login page.
     */
    public function index()
    {
        // $GoogleReCaptcha = GoogleReCaptcha::first();

        return response()
            ->view('admin.auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(AdminLoginRequest $request)
    {
        // check credentials
        $user = $this->checkCredentials($request);

        try {
            $roles = $user?->roles?->pluck('name')->toArray() ?? [];
        } catch (Exception $e) {
            $roles = [];
        }

        // check user is active
        if ($user && $user->is_active && !in_array('customer', $roles)) {
            Log::info('Admin Login Attempt: Starting OTP generation for ' . $user->email);

            try {
                // Generate OTP
                $otp = rand(100000, 999999);
                Log::info('OTP generated for ' . $user->email . ': ' . $otp);

                // Store OTP in UsersOtp table
                UsersOtp::updateOrCreate(
                    ['email' => $user->email, 'purpose' => 'login'],
                    [
                        'otp_code' => $otp,
                        'otp_expires_at' => now()->addMinutes(10),
                    ]
                );
                Log::info('OTP stored in users_otp table successfully for ' . $user->email);

                // Send Email (Async via Job after response)
                try {
                    SendLoginOtpJob::dispatchAfterResponse($user->email, $otp);
                    Log::info('OTP email job dispatched successfully to ' . $user->email);
                } catch (\Exception $e) {
                    // Log error but allow login to proceed
                    Log::error("Failed to dispatch OTP Job for " . $user->email . ": " . $e->getMessage());
                }

                // Store user ID in session
                session([
                    'temp_user_id' => $user->id,
                    'otp_resend_count' => 0,
                    'otp_last_sent_at' => time(), // Use Unix Timestamp
                ]);

                if ($request->wantsJson()) {
                    return response()->json(['success' => true, 'message' => 'OTP sent successfully.']);
                }

                return back()->with('verify_otp', true);

            } catch (\Exception $e) {
                Log::error('OTP Generation/Database error for ' . $user->email . '. Error: ' . $e->getMessage());
                
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'An error occurred while processing OTP.'], 500);
                }
                
                return back()->withErrors(['email' => 'An error occurred while processing OTP. Please check the logs.']);
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'email' => ['The provided credentials is invalid.'],
                ]
            ], 422);
        }

        // redirect back with error
        return back()->withErrors([
            'email' => 'The provided credentials is invalid.',
            'password' => 'The provided credentials is invalid.',
        ]);
    }

    public function resendOtp(Request $request)
    {
        $userId = session('temp_user_id');
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Session expired. Please login again.'], 401);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found.'], 404);
        }

        // Check Rate Limits
        $lastSent = session('otp_last_sent_at');
        if ($lastSent instanceof \Carbon\Carbon) {
            $lastSent = $lastSent->timestamp;
        }

        $resendCount = session('otp_resend_count', 0);
        $now = time();

        // 1. Cooldown Check (60 seconds)
        $diff = $now - $lastSent;

        if ($lastSent && $diff < 60) {
            $wait = 60 - $diff;
            return response()->json(['success' => false, 'message' => "Please wait {$wait} seconds before resending."], 429);
        }

        // 2. Max Limit Check (2 times)
        // Count 0 = Initial Send (Login)
        // Count 1 = First Resend
        // Count 2 = Second Resend
        if ($resendCount >= 2) {
            return response()->json(['success' => false, 'message' => 'Maximum resend limit reached (2 times).'], 422);
        }

        // Generate OTP
        $otp = rand(100000, 999999);

        // Update OTP in UsersOtp table
        UsersOtp::updateOrCreate(
            ['email' => $user->email, 'purpose' => 'login'],
            [
                'otp_code' => $otp,
                'otp_expires_at' => now()->addMinutes(10),
            ]
        );

        // Send Email (Async via Job after response)
        try {
            SendLoginOtpJob::dispatchAfterResponse($user->email, $otp);
        } catch (\Exception $e) {
            Log::error("Failed to dispatch OTP Resend Job: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to initiate OTP sending.'], 500);
        }

        // Update Session
        session([
            'otp_resend_count' => $resendCount + 1,
            'otp_last_sent_at' => time(),
        ]);

        return response()->json(['success' => true, 'message' => 'OTP resent successfully.']);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ]);

        $userId = session('temp_user_id');

        if (!$userId) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Session expired. Please login again.'], 401);
            }
            return to_route('admin.login')->withErrors(['email' => 'Session expired. Please login again.']);
        }

        $user = User::find($userId);

        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'User not found.'], 404);
            }
            return to_route('admin.login')->withErrors(['email' => 'User not found.']);
        }

        // Check OTP from UsersOtp table
        $otpRecord = UsersOtp::where('email', $user->email)
            ->where('purpose', 'login')
            ->first();

        if (!$otpRecord || $otpRecord->otp_code != $request->otp) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => ['otp' => ['Invalid OTP code.']]], 422);
            }
            return back()->with('verify_otp', true)->withErrors(['otp' => 'Invalid OTP code.']);
        }

        if ($otpRecord->otp_expires_at < now()) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => ['otp' => ['OTP has expired. Please login again to regenerate.']]], 422);
            }
            return back()->with('verify_otp', true)->withErrors(['otp' => 'OTP has expired. Please login again to regenerate.']);
        }

        // OTP Valid - Delete the record
        $otpRecord->delete();

        session()->forget('temp_user_id');

        Auth::login($user);

        $shop = generaleSetting('shop', $user);

        $redirectUrl = route('admin.dashboard.index');

        if (!$shop) {
            $redirectUrl = route('admin.dashboard.index');
        } elseif ($shop->id == generaleSetting('rootShop')?->id) {
            $redirectUrl = route('admin.dashboard.index');
        } else {
            $generalSetting = generaleSetting('setting');
            if ($generalSetting?->business_based_on != 'subscription' && $shop) {
                $redirectUrl = route('shop.dashboard.index');
            } else {
                $subscription = $shop->currentSubscription;
                if (!$subscription || ($subscription->ends_at && $subscription->ends_at->lt(now()))) {
                    $redirectUrl = route('shop.subscription.index');
                } else {
                    $redirectUrl = route('admin.dashboard.index');
                }
            }
        }

        if ($request->wantsJson()) {
            session()->flash('success', 'Login successfully');
            return response()->json(['success' => true, 'redirect_url' => $redirectUrl, 'message' => 'Login successfully']);
        }

        // redirect to dashboard
        return redirect($redirectUrl)->withSuccess('Login successfully');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        $user = auth()->user();

        // logout
        auth()->logout();
        session()->forget('current_shop_id');

        // invalidate session
        $request->session()->invalidate();

        // regenerate session
        $request->session()->regenerateToken();

        if ($user) {
            $cacheKeys = [
                'admin_all_orders',
                'shop_all_orders',
            ];

            foreach (OrderStatus::cases() as $status) {
                $cacheKeys[] = 'admin_status_' . Str::camel($status->value);
                $cacheKeys[] = 'shop_status_' . Str::camel($status->value);
            }

            foreach ($cacheKeys as $key) {
                Cache::forget($key);
            }
            Cache::forget('user_permissions_' . $user->id);
            Cache::forget('user_non_permissions_' . $user->id);
        }

        return to_route('admin.login')->withSuccess('Logout successfully');
    }

    /**
     * Check user exists or not and check password.
     */
    private function checkCredentials(AdminLoginRequest $request)
    {
        // 1. Check in User first (as requested)
        $User = User::where('email', $request->email)->first();

        if ($User && Hash::check($request->password, $User->password)) {
            // Credentials match in User.
            // Now we need to return a User object that Auth::login expects.

            // Try to find matching standard User
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $User->name,
                    'email' => $User->email,
                    'phone' => $User->phone,
                    'password' => $User->password, // Already hashed
                    'is_active' => $User->is_active,
                ]);
            }
            return $user;
        }

        // 2. Fallback to standard User check
        $user = User::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            return $user;
        }

        return false;
    }

    /**
     * Log the user out of the application.
     */

    // --- Forgot Password Methods Only ---

    public function sendPasswordOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $user = User::where('email', $request->email)->first();

        // Generate OTP
        $otp = rand(100000, 999999);

        // Store OTP in UsersOtp table
        UsersOtp::updateOrCreate(
            ['email' => $user->email, 'purpose' => 'reset_password'],
            [
                'otp_code' => $otp,
                'otp_expires_at' => now()->addMinutes(10),
            ]
        );

        try {
            Mail::to($user->email)->send(new ForgotPasswordOtpMail($otp));
            return response()->json(['success' => true, 'message' => 'OTP sent successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to send OTP.']);
        }
    }

    public function verifyPasswordOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|numeric|digits:6'
        ]);

        $otpRecord = UsersOtp::where('email', $request->email)
            ->where('purpose', 'reset_password')
            ->first();

        if (!$otpRecord || $otpRecord->otp_code != $request->otp) {
            return response()->json(['success' => false, 'message' => 'Invalid OTP code.']);
        }

        if ($otpRecord->otp_expires_at < now()) {
            return response()->json(['success' => false, 'message' => 'OTP has expired.']);
        }

        // OTP Valid - Do NOT clear yet
        return response()->json(['success' => true, 'message' => 'OTP valid. Please reset your password.']);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|numeric|digits:6',
            'password' => 'required|min:6|confirmed'
        ]);

        $otpRecord = UsersOtp::where('email', $request->email)
            ->where('purpose', 'reset_password')
            ->first();

        // Re-verify OTP to be safe
        if (!$otpRecord || $otpRecord->otp_code != $request->otp || $otpRecord->otp_expires_at < now()) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP.']);
        }

        $user = User::where('email', $request->email)->first();
        $hashedPassword = Hash::make($request->password);

        $user->update([
            'password' => $hashedPassword,
            'original_password' => $request->password, // Update original_password
        ]);

        // Sync with User
        $User = User::where('email', $user->email)->first();
        if ($User) {
            $User->update([
                'password' => $hashedPassword,
                'original_password' => $request->password,
            ]);
        }

        // Delete OTP record
        $otpRecord->delete();

        return response()->json(['success' => true, 'message' => 'Password reset successfully. You can now login.']);
    }
}
