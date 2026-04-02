<?php

namespace App\Http\Controllers\Shop\Auth;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\ShopCreateRequest;
use App\Models\GoogleReCaptcha;
use App\Models\User;
use App\Repositories\ShopRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Show the application login page.
     */
    public function index()
    {
        // $GoogleReCaptcha = GoogleReCaptcha::first();

        return view('shop.auth.login');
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
        } catch (\Throwable $th) {
            $roles = [];
        }

        // check user is active
        if ($user && $user->is_active && !in_array('customer', $roles)) {
            \Illuminate\Support\Facades\Log::info('Shop Login Attempt: Starting OTP generation for ' . $user->email);

            try {
                // Generate OTP
                $otp = rand(100000, 999999);
                \Illuminate\Support\Facades\Log::info('OTP generated for ' . $user->email . ': ' . $otp);

                // Store OTP in UsersOtp table
                \App\Models\UsersOtp::updateOrCreate(
                    ['email' => $user->email, 'purpose' => 'login'],
                    [
                        'otp_code' => $otp,
                        'otp_expires_at' => now()->addMinutes(10),
                    ]
                );
                \Illuminate\Support\Facades\Log::info('OTP stored in users_otp table successfully for ' . $user->email);

                // Send Email
                try {
                    \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserLoginOtpMail($otp));
                    \Illuminate\Support\Facades\Log::info('OTP email sent successfully to ' . $user->email);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to send OTP email to ' . $user->email . '. Error: ' . $e->getMessage());
                    return back()->withErrors(['email' => 'Failed to send OTP. Please check mail configuration.']);
                }

                // Store user ID in session
                session(['temp_user_id' => $user->id]);

                return back()->with('verify_otp', true);

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('OTP Generation/Database error for ' . $user->email . '. Error: ' . $e->getMessage());
                return back()->withErrors(['email' => 'An error occurred while processing OTP. Please check the logs.']);
            }
        } elseif ($user && !$user->is_active) {

            return back()->withError('Your account is not active. Please contact the admin to activate your shop or wait for approval!');
        }

        // redirect back with error
        return back()->withErrors([
            'email' => 'The provided credentials is invalid.',
            'password' => 'The provided credentials is invalid.',
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ]);

        $userId = session('temp_user_id');

        if (!$userId) {
            return to_route('shop.login')->withErrors(['email' => 'Session expired. Please login again.']);
        }

        $user = User::find($userId);

        if (!$user) {
            return to_route('shop.login')->withErrors(['email' => 'User not found.']);
        }

        // Check OTP from UsersOtp table
        $otpRecord = \App\Models\UsersOtp::where('email', $user->email)
            ->where('purpose', 'login')
            ->first();

        if (!$otpRecord || $otpRecord->otp_code != $request->otp) {
            return back()->with('verify_otp', true)->withErrors(['otp' => 'Invalid OTP code.']);
        }

        if ($otpRecord->otp_expires_at < now()) {
            return back()->with('verify_otp', true)->withErrors(['otp' => 'OTP has expired. Please login again to regenerate.']);
        }

        // OTP Valid - Login User
        $otpRecord->delete();

        session()->forget('temp_user_id');

        Auth::login($user);

        $shop = generaleSetting('shop', $user);

        if (!$shop) {
            return to_route('admin.dashboard.index')->withSuccess('Login successfully');
        }

        $rootShop = generaleSetting('rootShop');

        if ($shop->id == $rootShop->id) {
            return to_route('admin.dashboard.index')->withSuccess('Login successfully');
        }

        $generalSetting = generaleSetting('setting');

        if ($generalSetting?->business_based_on != 'subscription') {
            return to_route('shop.dashboard.index')->withSuccess('Login successfully');
        }

        $subscription = $shop->currentSubscription;

        if (!$subscription) {
            return to_route('shop.subscription.index')->withSuccess('Login successfully');
        }

        if ($subscription->ends_at && $subscription->ends_at->lt(now())) {
            return to_route('shop.subscription.index')->withSuccess('Login successfully');
        }

        // redirect to dashboard
        return to_route('shop.dashboard.index')->withSuccess('Login successfully');
    }

    /**
     * Check user exists or not and check password.
     */
    private function checkCredentials(AdminLoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            return $user;
        }

        return false;
    }

    public function create()
    {
        return view('shop.auth.create');
    }

    public function store(ShopCreateRequest $request)
    {
        $shop = ShopRepository::storeByRequest($request);

        $shop->user()->update(['is_active' => false]);

        return to_route('shop.login')->with('successAlert', 'Your account is pending. Please wait for the admin to activate your account!');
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

        return to_route('shop.login')->withSuccess('Logout successfully');
    }
}
