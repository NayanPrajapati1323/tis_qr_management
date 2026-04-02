<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\CompanyTest;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Chat;
use App\Models\ProductThumbnail;
use App\Http\Requests\ProductRequest;
use App\Repositories\ProductRepository;
use App\Events\AdminProductRequestEvent;
use App\Models\CropLanguage;
use App\Models\CropMaster;
use App\Models\CropQrLanguage;
use App\Models\Language;
use App\Models\QrTransfer;
use App\Repositories\FlashSaleRepository;
use App\Repositories\NotificationRepository;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Exception;

class QrController extends Controller
{
    /**
     * Display the product list.
     */
    public function index(Request $request)
    {
        // get category, brand and search from request
        $category = $request->category;
        $brand = $request->brand;
        $search = $request->search;
        $companyId = $request->company_id;

        $authUser = auth()->user();
        $roleId = $authUser->role_id;
        $isAdminCompany = $authUser->is_admin_company ?? 0;

        // filter products based on category, brand and search
        $cropDatas = CropMaster::when($brand, function ($query) use ($brand) {
            return $query->where('brand_id', $brand);
        })->when($category, function ($query) use ($category) {
            return $query->where('category_id', $category);
        })->when($companyId, function ($query) use ($companyId) {
            return $query->whereHas('user.company', function ($q) use ($companyId) {
                $q->where('id', $companyId);
            });
        })->when($search, function ($query) use ($search) {
            return $query->where('type', 'like', "%$search%")
                ->orWhere('name', 'like', "%$search%");
        });

        // Apply role-based filtering
        if ($roleId == 1) {
            // Super Admin - sees all QR codes
            // No additional filtering needed
        } elseif ($roleId == 2) {
            // Admin Company - sees QR codes from role 2 and 3 users
            $cropDatas->whereHas('user', function ($q) {
                $q->whereIn('role_id', [2, 3]);
            });
        }
        // elseif ($roleId == 2) {
        //     // Regular Role 2 - sees only QR codes from users they created
        //     $cropDatas->whereHas('user', function ($q) use ($authUser) {
        //         $q->where('created_by_id', $authUser->id);
        //     });
        // }
        elseif ($roleId == 3) {
            // End User - sees only their own QR codes
            $cropDatas->where('user_id', $authUser->id);
        } else {
            // No access for other roles
            $cropDatas->where('id', 0);
        }

        $cropDatas = $cropDatas->latest('id')->paginate(20)->withQueryString();

        // get brands and categories
        // $brands = $rootShop?->brands()->get();
        $categories = Category::active()->get();
        $companies = CompanyTest::all();

        // $flashSale = FlashSaleRepository::getIncoming()->first();
        $flashSale = null;

        return view('admin.qr.index', compact('cropDatas', 'categories', 'companies', 'flashSale'));
    }

    /**
     * Display the product details.
     */
    public function show($id)
    {
        $qr = CropMaster::findOrFail($id);
        $qr->load(['cropQrLanguages.language', 'category', 'medias']);
        return view('admin.qr.show', ['cropDatas' => $qr]);
    }

    /**
     * crete new product.
     */
    public function create()
    {
        $shop = generaleSetting('rootShop');

        // get brands, colors and categories
        // $brands = $shop?->brands()->isActive()->get();
        $categories = Category::whereNull('parent_id')->get();
        $langauges = Language::get();

        $authUser = auth()->user();
        $roleId = $authUser->role_id;
        $isAdminCompany = $authUser->is_admin_company ?? 0;

        // Filter users based on role
        if ($roleId == 3) {
            // End User - only see themselves
            $users = User::with('company')->where('id', $authUser->id)->get();
        } elseif ($roleId == 1) {
            // Super Admin - sees all role 2 and 3 users
            $users = User::with('company')->whereIn('role_id', [3])->get();
        } elseif ($roleId == 2) {
            // Admin Company - sees all role 2 and 3 users
            $users = User::with('company')->whereIn('role_id', [3])->get();
        }
        // elseif ($roleId == 2) {
        //     // Regular Role 2 - sees only users they created
        //     $users = User::with('company')->where('created_by_id', $authUser->id)->whereIn('role_id', [2, 3])->get();
        // }
        else {
            $users = collect(); // Empty collection
        }

        $products = collect(); // Initially empty, populated by category selection

        $htmlTree = $this->formatCategoryTree($categories);
        $attributeHtmlTree = $this->formatCategoryAttributeTree($categories);

        return view('admin.qr.create', compact('categories', 'htmlTree', 'attributeHtmlTree', 'langauges', 'users', 'products'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'user_id' => 'required',
            'name' => 'required',
            'product_id' => 'required',
            'category_id' => 'nullable',
            'thumbnail' => 'nullable', // Changed back to required (string path) as LFM returns a path
            'additionThumbnail' => 'nullable|array', // Corrected name to match Blade
        ]);

        $exists = CropMaster::where('user_id', $request->user_id)
            ->where('name', $request->name)
            ->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'This Name already exists for this user.'])->withInput();
        }

        $user = User::findOrFail($request->user_id);
        if ($user->available_qr <= 0) {
            // Check if user has active sell listings
            $hasListings = QrTransfer::where('from_company_id', $user->id)
                ->where('status', 'pending')
                ->whereNull('to_company_id')
                ->exists();

            if ($hasListings) {
                return redirect()->back()->withErrors(['user_id' => 'You have listed the sell QR. Cancel listings to restore quota or buy a new plan.']);
            }

            return redirect()->back()->withErrors(['user_id' => 'No available QR code limit. Please buy a plan.']);
        }
        $user->decrement('available_qr');

        $cropData = new CropMaster();

        $cropData->uuid = Str::random(20);
        $cropData->user_id = $request->user_id;
        $cropData->name = $request->name;
        $cropData->product_id = $request->product_id;
        $cropData->category_id = $request->category_id;
        $cropData->thumbnail = $request->thumbnail;
        $cropData->created_by = 'Admin' ?? 'Admin';
        $cropData->created_by_id = Auth::user()->id ?? '';
        $cropData->start_date = now();
        $cropData->end_date = now()->addYear();

        if ($request->has('is_old_qr') && $request->old_qr_number) {
            $cropData->old_qr_number = $request->old_qr_number;
        }

        if ($request->hasFile('thumbnail')) {
            $cropData->thumbnail = $request->file('thumbnail')->store('qrs', 'public');
        }

        // Generate QR Code
        $url = route('qr.show', $cropData->uuid); // Public route
        //store as an company_name/crop_name/qr_code.png
        $companyName = Str::slug($user->company?->name ?? 'default') ?: 'default';
        $cropName = Str::slug($cropData->name) ?: 'crop-' . $cropData->uuid;
        $qrCodeName = $companyName . '-' . $cropData->uuid . '.png';
        $directory = 'qrs/' . $companyName . '/' . $cropName;
        $qrPath = $directory . '/' . $qrCodeName;

        $absoluteDirectory = public_path('storage/' . $directory);
        if (!file_exists($absoluteDirectory)) {
            mkdir($absoluteDirectory, 0777, true);
        }

        try {
            $qrCode = new QrCode($url);
            $qrCode->setSize(300);

            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            $result->saveToFile(public_path('storage/' . $qrPath));

            $cropData->qr_code = $qrPath;
            $cropData->save();
        } catch (Exception $e) {
            Log::info("QR Generation Failed: " . $e->getMessage());
        }

        $cropData->save();

        $thumbnails = $request->additionThumbnail ?? [];
        $thumbnailNames = $request->additionThumbnailNames ?? [];

        foreach ($thumbnails as $key => $additionThumbnail) {
            if (empty($additionThumbnail))
                continue;

            $cropData->medias()->create([
                'additional_thumbnail' => $additionThumbnail,
                'name' => $thumbnailNames[$key] ?? null,
            ]);
        }

        if ($request->has('description') && is_array($request->input('description'))) {
            foreach ($request->input('description') as $lang => $content) {

                if (empty(trim(strip_tags($content)))) {
                    continue; // skip empty content
                }
                CropQrLanguage::create([
                    'crop_id' => $cropData->id,
                    'language_id' => $lang,
                    'content' => $content,
                    'ip_address' => request()->ip(),
                ]);
            }
        }

        return redirect()->route('admin.qr.index')->with('success', 'Crop created and QR generated successfully.');
    }

    public function getUserDetails($id)
    {
        $user = User::findOrFail($id);
        return response()->json([
            'available_qr' => $user->available_qr
        ]);
    }

    public function getProductDetails($id)
    {
        $product = Product::with('categories', 'cropLanguages')->findOrFail($id);

        $categories = $product->categories->pluck('id');
        $descriptions = [];
        if ($product->cropLanguages) {
            foreach ($product->cropLanguages as $lang) {
                $descriptions[$lang->language_id] = $lang->content;
            }
        }

        $categoryName = $product->category ? $product->category->name : '';

        return response()->json([
            'category_name' => $categoryName,
            'category_id' => $product->category_id,
            'descriptions' => $descriptions
        ]);
    }

    public function getProductsByCategory($categoryId)
    {
        $products = Product::where('category_id', $categoryId)
            ->orWhereHas('categories', function($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            })
            ->get(['id', 'name'])
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                ];
            });
            
        return response()->json($products);
    }

    private function formatCategoryTree($categories, $selectedCategories = [])
    {
        $selectedCategories = old('categories', $selectedCategories);

        $html = '<ul class="category-tree">';
        foreach ($categories as $category) {
            $checked = in_array($category->id, $selectedCategories) ? 'checked' : '';
            $html .= '<li id="' . $category->id . '" class="category">';
            $html .= '<input type="checkbox" name="categories[]" value="' . $category->id . '" id="category_' . $category->id . '" class="form-check-input category-checkbox" ' . $checked . '>';
            $html .= '<label for="category_' . $category->id . '">' . $category->name . '</label>';
            $html .= $this->formatCategoryTree($category->subCategories, $selectedCategories);
            $html .= '</li>';
        }
        $html .= '</ul>';

        return $html;
    }


    private function formatCategoryAttributeTree($categories, $selectedCategories = [], $selectedAttributes = [])
    {
        $selectedCategories = old('categories', $selectedCategories);

        $html = '<ul class="categoryAttribute-tree">';
        foreach ($categories as $category) {
            $checked = in_array($category->id, $selectedCategories) ? 'checked' : '';
            $html .= '<li id="' . $category->id . '" class="attributeCategory d-none attributeCategory-' . $category->id . '">';
            $html .= '<input type="checkbox" name="categories[]" disabled value="' . $category->id . '" id="categoryAttribute_' . $category->id . '" class="form-check-input attributeCategoryBox" ' . $checked . '>';
            $html .= '<label for="category_' . $category->id . '">' . $category->name . '</label>';
            // if ($category->attributes && $category->attributes->count()) {
            //     $html .= $this->formatAttributeTree($category->attributes, $selectedAttributes, $category->id);
            // }
            $html .= '</li>';
        }
        $html .= '</ul>';
        return $html;
    }

    private function formatAttributeTree($attributes, $selectedAttributes = [], $categoryId = null)
    {
        $selectedAttributes = old('category_attribute_ids', $selectedAttributes);

        $html = '<ul class="categoryAttribute-tree d-none categoryAttribute-tree-' . $categoryId . '" data-id="' . $categoryId . '">';
        foreach ($attributes as $attribute) {
            $checked = in_array($attribute->id, $selectedAttributes) ? 'checked' : '';
            $html .= '<li id="' . $attribute->id . '" class="attribute">';
            $html .= '<input type="checkbox" name="category_attribute_ids[]" disabled value="' . $attribute->id . '" id="attribute_' . $attribute->id . '" class="form-check-input attributeBox" ' . $checked . '>';
            $html .= '<label for="attribute_' . $attribute->id . '">' . $attribute->name . '</label>';
            if ($attribute->subAttributes && $attribute->subAttributes->count()) {
                $html .= $this->formatAttributeTree($attribute->subAttributes, $selectedAttributes, $categoryId);
            }
            $html .= '</li>';
        }
        $html .= '</ul>';
        return $html;
    }

    /**
     * Display the product edit form.
     */
    public function edit($id)
    {
        $qr = CropMaster::with('medias', 'cropQrLanguages', 'category', 'user.company')->findOrFail($id);
        $shop = generaleSetting('rootShop');

        // $brands = $shop?->brands()->isActive()->get();
        $categories = Category::whereNull('parent_id')->get();
        $langauges = Language::get();

        $authUser = auth()->user();
        $roleId = $authUser->role_id;
        $isAdminCompany = $authUser->is_admin_company ?? 0;

        // Filter users based on role (same as create)
        if ($roleId == 1) {
            $users = User::with('company')->whereIn('role_id', [3])->get();
        } elseif ($roleId == 2) {
            $users = User::with('company')->whereIn('role_id', [3])->get();
        }
        // elseif ($roleId == 3) {
        //     $users = User::with('company')->where('created_by_id', $authUser->id)->whereIn('role_id', [2, 3])->get();
        // }
        else {
            $users = User::with('company')->where('role_id', 3)->get();
        }

        $products = $qr->category_id ? Product::where('category_id', $qr->category_id)->get() : collect();

        $selectedCategories = [$qr->category_id];
        $htmlTree = $this->formatCategoryTree($categories, $selectedCategories);
        $attributeHtmlTree = $this->formatCategoryAttributeTree($categories, $selectedCategories);

        return view('admin.qr.edit', compact('qr', 'categories', 'htmlTree', 'attributeHtmlTree', 'langauges', 'users', 'products'));
    }

    /**
     * Update the product.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required',
            'name' => 'required',
            'product_id' => 'required',
            'category_id' => 'nullable',
            'thumbnail' => 'nullable',
            'additionThumbnail' => 'nullable|array',
        ]);

        $exists = CropMaster::where('user_id', $request->user_id)
            ->where('name', $request->name)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'This Name already exists for this user.'])->withInput();
        }

        $cropData = CropMaster::findOrFail($id);
        $cropData->user_id = $request->user_id;
        $cropData->name = $request->name;
        $cropData->product_id = $request->product_id;
        $cropData->category_id = $request->category_id;
        if ($request->thumbnail) {
            $cropData->thumbnail = $request->thumbnail;
        }

        if ($request->hasFile('thumbnail')) {
            $cropData->thumbnail = $request->file('thumbnail')->store('qrs', 'public');
        }

        if ($request->has('is_old_qr') && $request->old_qr_number) {
            $cropData->old_qr_number = $request->old_qr_number;
        } else {
            $cropData->old_qr_number = null;
        }

        $cropData->save();

        // Update Additional Thumbnails
        $cropData->medias()->delete();
        $thumbnails = $request->additionThumbnail ?? [];
        $thumbnailNames = $request->additionThumbnailNames ?? [];

        foreach ($thumbnails as $key => $additionThumbnail) {
            if (empty($additionThumbnail))
                continue;
            $cropData->medias()->create([
                'additional_thumbnail' => $additionThumbnail,
                'name' => $thumbnailNames[$key] ?? null,
            ]);
        }

        // Update Languages
        $cropData->cropQrLanguages()->delete();
        if ($request->has('description') && is_array($request->input('description'))) {
            foreach ($request->input('description') as $lang => $content) {
                if (empty(trim(strip_tags($content))))
                    continue;
                CropQrLanguage::create([
                    'crop_id' => $cropData->id,
                    'language_id' => $lang,
                    'content' => $content,
                    'ip_address' => request()->ip(),
                ]);
            }
        }

        return to_route('admin.qr.index')->withSuccess(__('Crop updated successfully!'));
    }

    /**
     * delete thumbnail
     */
    public function destroy($id)
    {
        $cropData = CropMaster::findOrFail($id);
        $cropData->delete();
        return back()->withSuccess(__('QR deleted successfully!'));
    }

    /**
     * delete thumbnail
     */
    public function thumbnailDestroy(ProductThumbnail $productThumbnail)
    {
        $productThumbnail->delete();
        return back()->withSuccess(__('Thumbnail deleted successfully!'));
    }

    /**
     * status toggle a product
     */
    public function statusToggle(Product $product)
    {
        if (!$product->is_approve) {
            return back()->withError(__('Sorry! Your Product is not approved yet!'));
        }

        $product->update([
            'is_active' => !$product->is_active,
        ]);

        return back()->withSuccess(__('Status updated successfully'));
    }

    /**
     * generate barcode
     */
    public function generateBarcode(Product $product)
    {
        if (!$product->code) {
            return back()->withError(__('Sorry! Your Product code is not generated yet!'));
        }

        $quantities = request('qty', 4);

        return view('admin.qr.barcode', compact('product', 'quantities'));
    }

    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->back()->with('success', 'Product restored successfully.');
    }
    public function onlyTrashedProduct()
    {
        $shop = generaleSetting('shop');
        $products = $shop?->products()->onlyTrashed()->latest('id')->paginate(20)->withQueryString();
        return view('admin.qr.trarhed', compact('products'));
    }


    /**
     * generate ai description
     */
    public function generateAIData(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'short_description' => 'nullable|string',
            ]);

            $chat = new Chat();
            $chat->systemMessage($request->name);

            $question = str_replace(
                ['{product_name}', '{short_description}'],
                [$request->name, $request->short_description],
                generaleSetting()->product_description
            );

            $question .= "Format the description with proper HTML tags (<p>, <h2>, <ul>, <li>) for CKEditor. Do not include extra phrases like 'The product is','```html', 'Sure', or 'Here is'. Just output the final formatted description.";

            $response = $chat->send($question);

            return response()->json($response);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function downloadSvg($id)
    {
        $cropData = CropMaster::with('user.company')->where('uuid', $id)->first() ?? CropMaster::findOrFail($id);
        $url = route('qr.show', $cropData->uuid ?? $cropData->id);

        $qrCode = new QrCode($url);
        $qrCode->setSize(300);

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);

        $companyName = Str::slug($cropData->user->company->name ?? 'default') ?: 'default';
        $cropName = trim(preg_replace('/[\\/\\\:*?"<>|]/', '-', $cropData->name)) ?: 'crop-' . ($cropData->uuid ?? $cropData->id);
        $filename = $companyName . '_' . $cropName . '_' . ($cropData->uuid ?? $cropData->id) . '.svg';

        return response($result->getString())
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function downloadPng($id)
    {
        $cropData = CropMaster::with('user.company')->where('uuid', $id)->first() ?? CropMaster::findOrFail($id);
        $url = route('qr.show', $cropData->uuid ?? $cropData->id);

        $qrCode = new QrCode($url);
        $qrCode->setSize(300);

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        $companyName = Str::slug($cropData->user->company->name ?? 'default') ?: 'default';
        $cropName = trim(preg_replace('/[\\/\\\:*?"<>|]/', '_', $cropData->name)) ?: 'crop-' . ($cropData->uuid ?? $cropData->id);
        $filename = $companyName . '_' . $cropName . '_' . ($cropData->uuid ?? $cropData->id) . '.png';

        return response($result->getString())
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function viewQr($id)
    {
        $cropData = CropMaster::where('uuid', $id)->first() ?? CropMaster::findOrFail($id);
        $url = route('qr.show', $cropData->uuid ?? $cropData->id);

        $qrCode = new QrCode($url);
        $qrCode->setSize(300);

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        return response($result->getString())
            ->header('Content-Type', 'image/png');
    }

    public function redirectOldQr($any = null)
    {
        // If accessing root, redirect to home landing page
        if (empty($any) || $any === '/') {
            return redirect()->route('home');
        }

        // 1. Check exact match (e.g. "n8xKjVMJpNV3vUc5rnMh" or "p/cmf7pvr001...")
        $qr = CropMaster::where('old_qr_number', $any)->first();

        // 2. If not found, check basename (e.g. "p/ID" -> "ID")
        if (!$qr && $any) {
            // Use explode to safely get last segment regardless of OS
            $segments = explode('/', $any);
            $basename = end($segments);

            if (!empty($basename)) {
                // Check Old QR Number again with basename
                $qr = CropMaster::where('old_qr_number', $basename)->first();

                // 3. Check if it's a valid UUID (New QR Code)
                if (!$qr) {
                    $qr = CropMaster::where('uuid', $basename)->first();
                }

                // 4. Check if it's a valid ID (New QR Code) - mostly for old integer IDs
                if (!$qr && is_numeric($basename)) {
                    $qr = CropMaster::where('id', $basename)->first();
                }
            }
        }

        if ($qr) {
            return redirect()->route('qr.show', $qr->uuid ?? $qr->id);
        }

        // 5. Fallback to App structure (Frontend)
        return view('app');
    }
}
