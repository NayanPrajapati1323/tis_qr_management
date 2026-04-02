<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CompanyTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Repositories\MediaRepository;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('customer.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|unique:companies_test,email',
            'phone' => 'required|unique:users,phone|min:10|max:10',
            'address' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'pincode' => 'required|string|min:6|max:6',
            'customer_care_number_1' => 'required|min:10|max:10',
            'customer_care_number_2' => 'nullable|digits:10',
            'gst_number' => 'nullable|regex:/^[0-9]{2}[a-zA-Z]{5}[0-9]{4}[a-zA-Z]{1}[1-9a-zA-Z]{1}[a-zA-Z0-9]{1}[0-9a-zA-Z]{1}$/|max:15',
            'pancard' => 'nullable|regex:/^[a-zA-Z]{5}[0-9]{4}[a-zA-Z]{1}$/|max:12',
            'password' => 'required|min:6|confirmed',
            'logo' => 'required_without:logo_base64|image|mimes:jpeg,png,jpg,gif|max:2048',
            'referral_code' => 'nullable|string|exists:users,referral_code',
        ], [
            'customer_care_number_2.digits' => 'Customer Care Number 2 must be exactly 10 digits.',
            'gst_number.regex' => 'The GST number format is invalid.',
            'pancard.regex' => 'The PAN card format is invalid.',
        ]);

        // Handle Company Logo
        $companyLogoPath = null;
        if ($request->hasFile('logo')) {
            $media = MediaRepository::storeByRequest(
                $request->file('logo'),
                'company_logos',
                'image'
            );
            $companyLogoPath = 'storage/' . $media->src;
        } elseif ($request->filled('logo_base64')) {
            $image_parts = explode(";base64,", $request->logo_base64);
            $image_type_aux = explode("image/", $image_parts[0]);
            if (isset($image_type_aux[1]) && isset($image_parts[1])) {
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $filename = uniqid() . '.' . $image_type;
                $path = 'company_logos/' . $filename;
                Storage::disk('public')->put($path, $image_base64);

                $media = \App\Models\Media::create([
                    'type' => 'image',
                    'name' => 'logo_retained.' . $image_type,
                    'src' => $path,
                    'extension' => $image_type,
                ]);
                $companyLogoPath = 'storage/' . $media->src;
            }
        }

        // Generate unique referral code from username (first 3 letters + 3 random chars)
        $namePrefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $request->user_name), 0, 3));
        if (strlen($namePrefix) < 3) {
            $namePrefix = str_pad($namePrefix, 3, 'X');
        }

        do {
            $randomSuffix = strtoupper(\Illuminate\Support\Str::random(3));
            $generatedCode = $namePrefix . $randomSuffix;
        } while (User::where('referral_code', $generatedCode)->exists());

        // Handle Referred By
        $referrerId = null;
        if ($request->filled('referral_code')) {
            $referrer = User::where('referral_code', $request->referral_code)->first();
            if ($referrer) {
                $referrerId = $referrer->id;
            }
        }

        // Create User
        $user = User::create([
            'name' => $request->user_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'original_password' => $request->password,
            'referral_code' => $generatedCode,
            'logo' => null,
            'created_by_id' => 1,
            'role_id' => 3,
            'ip_address' => $request->ip(),
            'is_active' => 1,
        ]);

        // Create referral relationship if referrer exists
        if ($referrerId) {
            \App\Models\UserReferral::create([
                'user_id' => $user->id,
                'referrer_id' => $referrerId,
            ]);
        }

        // Create CompanyTest
        CompanyTest::create([

            'created_by_id' => $user->id,
            'name' => $request->company_name,
            'email' => $request->company_email,
            'address' => $request->address,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'customer_care_number_1' => $request->customer_care_number_1,
            'customer_care_number_2' => $request->customer_care_number_2,
            'gst_number' => $request->gst_number,
            'pancard' => $request->pancard,
            'logo' => $companyLogoPath,
            'created_by' => $user->name,
        ]);

        // Auto login or redirect?
        // Auth::login($user); 

        return redirect()->route('admin.login')->with('success', 'Registration successful. Please login.');
    }
}
