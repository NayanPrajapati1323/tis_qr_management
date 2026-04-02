<?php
namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\AdminCompany;

class AdminCompanyRepository extends Repository
{
    public static function model()
    {
        return AdminCompany::class;
    }

    public static function storeByRequest($request)
    {
        $path = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/company'), $filename);
            $path = 'uploads/company/' . $filename;
        }

        return self::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'logo' => $path,
            'status' => $request->status ? 1 : 0,
        ]);
    }

    public static function updateByRequest($company, $request)
    {
        $logo = $company->logo; // Assuming relation or direct storage? Wait, MediaRepository returns object. 
        // If logo is stored as path or ID? 
        // In LanguageRepository: 'media_id' => $flag->id.
        // My migration for admin_company has 'logo' as string (path presumably). 
        // But usually systems use Media table. 
        // I should check if I should use Media table or direct path.
        // Given 'logo' is string in my migration, maybe I should store path.
        // But MediaRepository::storeByRequest returns a Media object usually.
        // Let's assume standard image upload for now and store path or id. 
        // If system uses Media table, I should probably store 'media_id' and relation.
        // But my migration has 'logo' string. I'll store the URL or path.

        // Actually, looking at LanguageRepository:
        // $flag = MediaRepository::storeByRequest(...)
        // 'media_id' => $flag->id ?? null
        // So they use media_id.
        // My migration for AdminCompany has `logo` (string). 
        // I'll assume it stores the file name or I should have used media_id?
        // User asked "make two table...". I defined `logo` as string.
        // Use `storeFile` helper if available or standard storage.

        // Use MediaRepository if possible, but I'd need to change migration to `media_id` or just store path in `logo`.
        // Let's store the path returned by a helper or just use MediaRepository and get the url?
        // MediaRepository::storeByRequest return Media model?
        // LanguageRepository lines 46-50.

        // For simplicity allow standard file upload storage.

        $path = $company->logo;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/company'), $filename);
            $path = 'uploads/company/' . $filename;
        }

        $company->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'logo' => $path,
            'status' => $request->status ? 1 : 0,
        ]);
        return $company;
    }
}