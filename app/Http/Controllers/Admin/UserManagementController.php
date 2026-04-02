<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CompanyTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

use App\Repositories\MediaRepository;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $authUser = auth()->user();
        $roleId = $authUser->role_id;
        $isAdminCompany = $authUser->is_admin_company ?? 0;

        // Base query with role filtering
        $query = User::query()->latest('id')->with('company', 'standardUser');

        // Apply role-based filtering
        if ($roleId == 1) {
            // Super Admin - sees all role 2 and 3 users
            $query->whereIn('role_id', [2, 3]);
        } elseif ($roleId == 2) {
            // Admin Company - sees all role 2 and 3 users
            $query->whereIn('role_id', [3]);
        } elseif ($roleId == 2) {
            // Regular Role 2 User - sees only users they created
            $query->where('created_by_id', $authUser->id)->whereIn('role_id', [3]);
        } else {
            // Role 3 or other - no access to user management
            $query->where('id', 0); // Will return empty results
        }

        // Apply search filter if provided
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
            $query->orWhereHas('company', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20);

        return view('admin.user-management.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user-management.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|unique:companies_test,email',
            'phone' => 'required|unique:users,phone',
            'address' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'pincode' => 'required|string|max:20',
            'customer_care_number_1' => 'required|string|max:20',
            'password' => 'required|min:6|confirmed',
            'user_logo' => 'nullable',
            'logo' => 'nullable',
        ]);

        // Create standard user for Auth

        // Handle User Logo
        $userLogoPath = null;
        if ($request->hasFile('user_logo')) {
            $media = MediaRepository::storeByRequest(
                $request->file('user_logo'),
                'user_logos',
                'image'
            );
            $userLogoPath = 'storage/' . $media->src;
        } elseif ($request->filled('user_logo')) {
            $userLogoPath = 'storage/' . $request->user_logo;
        }

        // Create User
        $User = User::create([
            'name' => $request->user_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'original_password' => $request->password,
            'logo' => $userLogoPath,
            'created_by_id' => auth()->id(),
            'ip_address' => $request->ip(),
            'gst_number' => null, // Not in user form
            'pancard' => null, // Not in user form
            'is_active' => $request->has('user_active') ? 1 : 0,
            'role_id' => 3,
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
        } elseif ($request->filled('logo')) {
            $companyLogoPath = 'storage/' . $request->logo;
        }

        // Create CompanyTest
        CompanyTest::create([
            'created_by_id' => $User->id, // Link to User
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
            'created_by' => auth()->user()->name,
        ]);

        return to_route('admin.user-management.index')->withSuccess(__('User and Company created successfully'));
    }

    // Since we changed the Index to list User, the 'edit' route will handle User ID
    public function edit($id)
    {
        $user = User::with('company', 'standardUser')->findOrFail($id);
        // We might need to adapt the view to use $user->company->... properties
        return view('admin.user-management.edit', compact('user'));
    }

    public function show($id)
    {
        $user = User::with('company', 'standardUser')->where('role_id', 3)->findOrFail($id);
        return view('admin.user-management.show', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $User = User::with(['company', 'standardUser'])->findOrFail($id);

        $standardUserId = $User->standardUser ? $User->standardUser->id : null;
        $companyId = $User->company ? $User->company->id : null;

        $request->validate([
            'user_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|unique:users,phone,' . $id,
            'company_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'pincode' => 'required|string|max:20',
            'customer_care_number_1' => 'required|string|max:20',
            'user_logo' => 'nullable',
            'logo' => 'nullable',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $request->validate([
            'company_email' => 'required|email|unique:companies_test,email,' . $companyId,
        ]);

        if ($User->standardUser) {
            $User->standardUser->update([
                'name' => $request->user_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'is_active' => $request->has('user_active') ? 1 : 0,
            ]);

            if ($request->filled('password')) {
                $User->standardUser->update([
                    'password' => Hash::make($request->password),
                ]);
            }
        }

        $userLogoPath = $User->logo;
        if ($request->hasFile('user_logo')) {
            // Delete old
            if ($User->logo) {
                $oldPath = str_replace('storage/', '', $User->logo);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $media = MediaRepository::storeByRequest(
                $request->file('user_logo'),
                'user_logos',
                'image'
            );
            $userLogoPath = 'storage/' . $media->src;
        } elseif ($request->filled('user_logo')) {
            $userLogoPath = 'storage/' . $request->user_logo;
        }

        $updateData = [
            'name' => $request->user_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'is_active' => $request->has('user_active') ? 1 : 0,
            'logo' => $userLogoPath,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $User->update($updateData);

        $companyLogoPath = $User->company ? $User->company->logo : null;
        if ($request->hasFile('logo')) {
            if ($companyLogoPath) {
                $oldPath = str_replace('storage/', '', $companyLogoPath);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $media = MediaRepository::storeByRequest(
                $request->file('logo'),
                'company_logos',
                'image'
            );
            $companyLogoPath = 'storage/' . $media->src;
        } elseif ($request->filled('logo')) {
            $companyLogoPath = 'storage/' . $request->logo;
        }

        if ($User->company) {
            $User->company->update([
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
            ]);
        } else {
            CompanyTest::create([
                'created_by_id' => $User->id,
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
                'created_by' => auth()->user()->name,
            ]);
        }

        return to_route('admin.user-management.index')->withSuccess(__('User and Company updated successfully'));
    }

    public function destroy($id)
    {
        $User = User::findOrFail($id);

        // Delete Company
        $User->company()->delete();

        // Delete Standard User
        if ($standardUser = $User->standardUser) {
            // Clean up media if needed
            $standardUser->delete();
        }

        $User->delete();

        return back()->withSuccess(__('User and Company deleted successfully'));
    }

    public function statusToggle($id)
    {
        // Expecting User ID
        $User = User::with('standardUser')->findOrFail($id);

        $User->update([
            'is_active' => !$User->is_active,
        ]);

        if ($User->standardUser) {
            $User->standardUser->update([
                'is_active' => $User->is_active,
            ]);
        }

        return back()->withSuccess(__('Status updated successfully'));
    }

    public function resetPassword(Request $request, $id)
    {
        $User = User::with('standardUser')->findOrFail($id);

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        if ($User->standardUser) {
            $User->standardUser->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $User->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->withSuccess(__('Password updated successfully'));
    }
}
