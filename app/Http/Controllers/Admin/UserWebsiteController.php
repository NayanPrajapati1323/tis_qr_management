<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserLandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class UserWebsiteController extends Controller
{
    /**
     * Admin listing: all users with their website status (role 1 & 2 only).
     */
    public function index()
    {
        abort_unless(in_array(Auth::user()->role_id, [1, 2]), 403);

        $users = User::where('role_id', 3)
            ->with('landingPage')
            ->latest()
            ->paginate(20);

        return view('admin.user-website.index', compact('users'));
    }

    /**
     * Edit landing page for a specific user.
     * - role 1 & 2 can edit anyone's
     * - role 3 can only edit their own
     */
    public function edit($userId = null)
    {
        $authUser = Auth::user();
        $isAdmin = in_array($authUser->role_id, [1, 2]);

        // Determine whose page to edit
        if ($isAdmin && $userId) {
            $user = User::where('role_id', 3)->findOrFail($userId);
        } else {
            // Client edits own page
            $user = $authUser;
            if ($user->role_id != 3) {
                abort(403, 'Access denied.');
            }
        }

        // Auto-generate username if not set
        if (!$user->username) {
            $base = Str::slug($user->name);
            $username = $base;
            $i = 1;
            while (User::where('username', $username)->where('id', '!=', $user->id)->exists()) {
                $username = $base . $i++;
            }
            $user->update(['username' => $username]);
        }

        $page = $user->landingPage ?? new UserLandingPage(['user_id' => $user->id]);

        return view('admin.user-website.edit', compact('user', 'page', 'isAdmin'));
    }

    /**
     * Save / update the landing page content.
     */
    public function update(Request $request, $userId = null)
    {
        $authUser = Auth::user();
        $isAdmin = in_array($authUser->role_id, [1, 2]);

        if ($isAdmin && $userId) {
            $user = User::where('role_id', 3)->findOrFail($userId);
        } else {
            $user = $authUser;
            if ($user->role_id != 3) {
                abort(403);
            }
        }

        // Validate + handle username
        $request->validate([
            'username' => [
                'nullable',
                'string',
                'alpha_dash',
                'max:60',
                \Illuminate\Validation\Rule::unique('users', 'username')->ignore($user->id)
            ],
            'website_active' => ['nullable', 'boolean'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'hero_cta_text' => ['nullable', 'string', 'max:100'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_description' => ['nullable', 'string', 'max:2000'],
            'stat1_number' => ['nullable', 'string', 'max:50'],
            'stat1_label' => ['nullable', 'string', 'max:100'],
            'stat2_number' => ['nullable', 'string', 'max:50'],
            'stat2_label' => ['nullable', 'string', 'max:100'],
            'stat3_number' => ['nullable', 'string', 'max:50'],
            'stat3_label' => ['nullable', 'string', 'max:100'],
            'contact_title' => ['nullable', 'string', 'max:255'],
            'contact_description' => ['nullable', 'string', 'max:1000'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'seller_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ]);

        // Update user columns
        $updateData = [
            'username' => $request->username ?: $user->username,
        ];

        // Only admins (Role 1 & 2) can change website status
        if ($isAdmin) {
            $updateData['website_active'] = $request->boolean('website_active');
        }

        $user->update($updateData);

        $pageData = $request->only([
            'hero_title',
            'hero_subtitle',
            'hero_description',
            'hero_cta_text',
            'about_title',
            'about_description',
            'stat1_number',
            'stat1_label',
            'stat2_number',
            'stat2_label',
            'stat3_number',
            'stat3_label',
            'contact_title',
            'contact_description',
            'primary_color',
        ]);

        if ($request->hasFile('seller_image')) {
            $path = $request->file('seller_image')->store('user_landing_pages', 'public');
            $pageData['seller_image'] = asset('storage/' . $path);
        }

        UserLandingPage::updateOrCreate(
            ['user_id' => $user->id],
            $pageData
        );

        return redirect()->back()->with('success', 'Website settings saved successfully!');
    }
}
