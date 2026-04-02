<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Repositories\MediaRepository;

class ManageAdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role_id', 2)->latest('id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20);

        return view('admin.manage-admin-user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.manage-admin-user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'password' => 'required|min:6|confirmed',
            'logo' => 'nullable',
        ]);

        // Handle User Logo
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $media = MediaRepository::storeByRequest(
                $request->file('logo'),
                'user_logos',
                'image'
            );
            $logoPath = 'storage/' . $media->src;
        } elseif ($request->filled('logo')) {
            $logoPath = 'storage/' . $request->logo;
        }

        // Create User
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'original_password' => $request->password,
            'logo' => $logoPath,
            'created_by_id' => auth()->id(),
            'ip_address' => $request->ip(),
            'is_active' => $request->has('is_active') ? 1 : 0,
            'is_admin_company' => $request->has('is_admin_company') ? 1 : 0,
            'role_id' => 2, // Must be 2
        ]);

        return to_route('admin.manage-admin-user.index')->withSuccess(__('Admin User created successfully'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.manage-admin-user.edit', compact('user'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.manage-admin-user.show', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $User = User::findOrFail($id);
        $standardUserId = $User->standardUser ? $User->standardUser->id : null;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|unique:users,phone,' . $id,
            'logo' => 'nullable',
            'password' => 'nullable|min:6|confirmed',
        ]);

        if ($User->standardUser) {
            $User->standardUser->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]);

            if ($request->filled('password')) {
                $User->standardUser->update([
                    'password' => Hash::make($request->password),
                ]);
            }
        }

        $logoPath = $User->logo;
        if ($request->hasFile('logo')) {
            // Delete old
            if ($User->logo) {
                $oldPath = str_replace('storage/', '', $User->logo);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $media = MediaRepository::storeByRequest(
                $request->file('logo'),
                'user_logos',
                'image'
            );
            $logoPath = 'storage/' . $media->src;
        } elseif ($request->filled('logo')) {
            $logoPath = 'storage/' . $request->logo;
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'is_admin_company' => $request->has('is_admin_company') ? 1 : 0,
            'logo' => $logoPath,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
            $updateData['original_password'] = $request->password;
        }

        $User->update($updateData);

        return to_route('admin.manage-admin-user.index')->withSuccess(__('Admin User updated successfully'));
    }

    public function destroy($id)
    {
        $User = User::findOrFail($id);

        // Delete Standard User
        if ($standardUser = $User->standardUser) {
            $standardUser->delete();
        }

        $User->delete();

        return back()->withSuccess(__('Admin User deleted successfully'));
    }

    public function statusToggle($id)
    {
        $User = User::findOrFail($id);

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
}
