<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Repositories\MediaRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $companies = User::where('is_admin_company', 1)->latest();

        if ($request->filled('search')) {
            $companies->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $companies = $companies->paginate(20);

        return view('admin.company.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.company.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'password' => 'required|min:8|confirmed',
            'logo' => 'nullable',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $media = MediaRepository::storeByRequest(
                $request->file('logo'),
                'company_logos',
                'image'
            );
            $logoPath = 'storage/' . $media->src;
        } elseif ($request->filled('logo')) {
            // Handle LFM or string path
            $logoPath = $request->logo;
            // Ensure proper storage prefix if missing and it's a relative path
            if ($logoPath && !str_starts_with($logoPath, 'storage/') && !str_starts_with($logoPath, 'http')) {
                $logoPath = 'storage/' . $logoPath;
            }
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'original_password' => $request->password,
            'address' => $request->address,
            'phone' => $request->phone,
            'logo' => $logoPath,
            'is_active' => 1,
            'is_admin_company' => 1,
            'role_id' => 2,
        ]);

        return to_route('admin.company.index')->withSuccess(__('Company created successfully'));
    }

    public function edit($id)
    {
        $company = User::where('is_admin_company', 1)->findOrFail($id);
        return view('admin.company.edit', compact('company'));
    }

    public function update(Request $request, $id)
    {
        $company = User::where('is_admin_company', 1)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required',
            'password' => 'nullable|min:8|confirmed',
            'logo' => 'nullable',
        ]);

        $logoPath = $company->logo;
        if ($request->hasFile('logo')) {
            if ($company->logo) {
                $oldPath = str_replace('storage/', '', $company->logo);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $media = MediaRepository::storeByRequest(
                $request->file('logo'),
                'company_logos',
                'image'
            );
            $logoPath = 'storage/' . $media->src;
        } elseif ($request->filled('logo')) {
            $logoPath = $request->logo;
            if ($logoPath && !str_starts_with($logoPath, 'storage/') && !str_starts_with($logoPath, 'http')) {
                $logoPath = 'storage/' . $logoPath;
            }
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'logo' => $logoPath,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
            $updateData['original_password'] = $request->password;
        }

        $company->update($updateData);

        return to_route('admin.company.index')->withSuccess(__('Company updated successfully'));
    }

    public function destroy($id)
    {
        $company = User::where('is_admin_company', 1)->findOrFail($id);

        if ($company->logo) {
            $oldPath = str_replace('storage/', '', $company->logo);
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $company->delete();

        return back()->withSuccess(__('Company deleted successfully'));
    }
}
