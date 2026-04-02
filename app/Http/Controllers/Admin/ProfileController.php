<?php

namespace App\Http\Controllers\Admin;

use App\Models\CompanyTest;
use App\Repositories\MediaRepository;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.profile.index');
    }

    /**
     * edit profile
     *
     * @return \Illuminate\View\View
     */
    public function edit(Request $request)
    {
        $user = auth()->user();

        return view('admin.profile.edit', compact('user'));
    }

    /**
     * update profile
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|unique:users,phone,' . $user->id,
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email',
        ]);

        $companyId = $user->company ? $user->company->id : null;
        if ($companyId) {
            $request->validate(['company_email' => 'unique:companies_test,email,' . $companyId]);
        } else {
            $request->validate(['company_email' => 'unique:companies_test,email']);
        }


        // Handle Company Logo
        $companyLogoPath = $user->company->logo ?? null;
        $mediaId = $user->media_id;

        if ($request->hasFile('logo')) {
            $media = MediaRepository::storeByRequest(
                $request->file('logo'),
                'company_logos',
                'image'
            );
            $companyLogoPath = 'storage/' . $media->src;
            $mediaId = $media->id;
        }

        // Update or Create Company
        CompanyTest::updateOrCreate(
            ['created_by_id' => $user->id],
            [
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
            ]
        );

        // Update User
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'media_id' => $mediaId,
            'logo' => $companyLogoPath,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }



        $user->update($userData);

        return to_route('admin.profile.index')->withSuccess(__('Profile updated successfully'));
    }

    /**
     * show change password form
     */
    public function changePassword()
    {
        return view('admin.profile.change-password');
    }

    /**
     * change password
     *
     * @model User $user
     */
    public function updatePassword(ChangePasswordRequest $request)
    {
        /** @var App\Models\User $user */
        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withError(__('You have entered wrong password'));
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->withSuccess(__('password change successfully'));
    }
}
