<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\CropMaster;

class QrPageController extends Controller
{
    public function show($qr_id)
    {
        // 1. Check if the provided ID matches an Old QR Number
        $oldQr = CropMaster::where('old_qr_number', $qr_id)->first();
        if ($oldQr) {
            return redirect()->route('qr.show', $oldQr->uuid ?? $oldQr->id);
        }
        // 2. Normal Lookup (UUID or ID)
        $qr = CropMaster::where('uuid', $qr_id)->firstOrFail();
        $qr->load(['cropQrLanguages.language', 'category', 'medias']);

        $User = \App\Models\User::with('company')->find($qr->user_id);
        $companyTest = $User?->company;

        // Construct full address
        $addressParts = [$companyTest?->address ?? $User?->address ?? ''];
        if ($companyTest) {
            if (!empty($companyTest->state))
                $addressParts[] = $companyTest->state;
            if (!empty($companyTest->pincode))
                $addressParts[] = $companyTest->pincode;
        }
        $fullAddress = implode(', ', array_filter($addressParts));

        // Helper to resolve image URL
        $getImageUrl = function ($path) {
            if (empty($path))
                return null;
            if (Str::startsWith($path, ['http://', 'https://']))
                return $path;

            $path = ltrim($path, '/');

            // Check if path already contains storage/
            if (Str::startsWith($path, 'storage/')) {
                return asset($path);
            }

            return asset('storage/' . $path);
        };

        // Map Varieties
        $varieties = $qr->medias->map(function ($media) use ($getImageUrl) {
            return (object) [
                'name' => $media->name ?? 'Variety',
                'image' => $media->additional_thumbnail ? $getImageUrl($media->additional_thumbnail) : asset('default/default.jpg'),
            ];
        });

        if ($varieties->isEmpty()) {
            $varieties = $qr->thumbnails()->map(function ($thumb) {
                return (object) [
                    'name' => 'Variety',
                    'image' => $thumb->thumbnail
                ];
            });
        }

        // Map Languages
        $languages = $qr->cropQrLanguages->map(function ($cropLang) {
            $langName = $cropLang->language->title ?? $cropLang->language->name ?? 'Unknown';
            return (object) [
                'name' => $langName,
                'description' => $cropLang->content
            ];
        });

        $data = (object) [
            'company_name' => $companyTest?->name ?? $companyTest?->company_name ?? $User?->name ?? 'Company Name',
            'company_logo' => $getImageUrl($companyTest?->logo ?? $User?->logo),
            'address' => $fullAddress,
            'helpline_number_primary' => $companyTest?->customer_care_number_1 ?? $companyTest?->phone ?? $User?->phone ?? '',
            'helpline_number_secondary' => $companyTest?->customer_care_number_2 ?? '',
            'email' => $companyTest?->email ?? $User?->email ?? '',
            'crop_name' => $qr->name,
            'category_name' => $qr->category->name ?? '',
            'crop_image' => $qr->thumbnailUrl(),
            'type' => $qr->type,
            'varieties' => $varieties,
            'languages' => $languages
        ];

        return view('qr.show', compact('data'));
    }
}
