<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Services\Chat;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ProductThumbnail;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Repositories\ProductRepository;
use App\Models\CropLanguage;
use App\Models\Language;
use App\Repositories\FlashSaleRepository;
use App\Repositories\NotificationRepository;
use App\Models\Brand;
use App\Repositories\ShopRepository;
use Exception;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(Request $request)
    {
        // get category, brand and search from request
        $category = $request->category;
        $brand = $request->brand;
        $search = $request->search;
        $viewType = $request->view_type; // grid or list

        // filter products based on category, brand and search
        $products = Product::with('category', 'cropLanguages.language')
            ->when($brand, function ($query) use ($brand) {
                return $query->where('brand_id', $brand);
            })->when($category, function ($query) use ($category) {
                return $query->where('category_id', $category);
            })->when($search, function ($query) use ($search) {
                return $query->where('name', 'like', "%$search%");
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $categories = Category::active()->get();
        // $brands = Brand::where('is_active', '1')->get(); // If needed for filters

        $flashSale = FlashSaleRepository::getIncoming()->first();

        // Pass 'shops' if needed for old admin view compatibility, or remove if fully migrated to new view style
        // $shops = ShopRepository::query()->isActive()->get(); 

        return view('admin.product.index', compact('products', 'categories', 'flashSale'));
    }

    /**
     * Display the product details.
     */
    public function show(Product $product)
    {
        return view('admin.product.show', compact('product'));
    }

    /**
     * Create new product.
     */
    public function create()
    {
        // $shop = generaleSetting('rootShop'); // Might be admin shop

        // get brands, colors and categories
        // $brands = Brand::where('is_active', '1')->get(); // Direct query instead of via shop relationship
        $categories = Category::whereNull('parent_id')->get();
        $langauges = Language::get();

        $htmlTree = $this->formatCategoryTree($categories);
        $attributeHtmlTree = $this->formatCategoryAttributeTree($categories);

        return view('admin.product.create', compact('categories', 'htmlTree', 'attributeHtmlTree', 'langauges'));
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
     * Store new product.
     */
    public function store(ProductRequest $request)
    {
        // Admin creating product directly
        // Ensure ProductRepository handles 'shop_id' if needed, or make it nullable.
        // Assuming current login user (Admin) is sufficient context or shop_id can be null/admin's shop.

        ProductRepository::storeByRequest($request);

        return to_route('admin.product.index')->withSuccess(__('Product created successfully!'));
    }

    /**
     * Display the product edit form.
     */
    public function edit(Product $product)
    {
        // get brands, and categories
        // $brands = Brand::where('is_active', '1')->get();
        $categories = Category::get();
        $htmlTree = $this->formatCategoryTree($categories, $product->categories?->pluck('id')->toArray());

        // $attributeHtmlTree = $this->formatCategoryAttributeTree($categories, $product->categories?->pluck('id')->toArray(), $product->categoryAttributes?->pluck('id')->toArray());

        $metaKeywords = explode(',', $product->meta_keywords) ?: [];

        $langauges = Language::get();

        return view('admin.product.edit', compact('product', 'categories', 'metaKeywords', 'htmlTree', 'langauges'));
    }

    /**
     * Update the product.
     */
    public function update(ProductRequest $request, Product $product)
    {
        // Code uniqueness check (optional, if needed globally)
        if ($request->filled('code')) {
            $exists = Product::where('code', $request->code)->where('id', '!=', $product->id)->exists(); # Global check
            if ($exists) {
                return back()->withInput()->withErrors(['code' => __('Product code already exists!')])->with('error', __('Product code already exists!'));
            }
        }

        ProductRepository::updateByRequest($request, $product);

        return to_route('admin.product.index')->withSuccess(__('Product updated successfully!'));
    }

    /**
     * Delete product.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->withSuccess(__('Product deleted successfully!'));
    }

    /**
     * Delete thumbnail.
     */
    public function thumbnailDestroy(ProductThumbnail $productThumbnail)
    {
        $productThumbnail->delete();
        return back()->withSuccess(__('Thumbnail deleted successfully!'));
    }

    /**
     * Status toggle a product.
     */
    public function statusToggle(Product $product)
    {
        // Admin can toggle status freely
        $product->update([
            'is_active' => !$product->is_active,
        ]);

        return back()->withSuccess(__('Status updated successfully'));
    }

    /**
     * Approve the product (from old Admin controller, might be relevant if products are 'draft' first)
     */
    public function approve(Product $product)
    {
        $product->update([
            'is_approve' => true,
            'is_new' => false,
            'is_active' => true,
        ]);
        return back()->withSuccess(__('Product approved successfully'));
    }

    /**
     * Generate barcode.
     */
    public function generateBarcode(Product $product)
    {
        if (!$product->code) {
            return back()->withError(__('Sorry! Your Product code is not generated yet!'));
        }

        $quantities = request('qty', 4);

        return view('admin.product.barcode', compact('product', 'quantities'));
    }

    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->back()->with('success', 'Product restored successfully.');
    }

    public function onlyTrashedProduct()
    {
        $products = Product::onlyTrashed()->latest('id')->paginate(20)->withQueryString();
        return view('admin.product.trarhed', compact('products'));
    }

    /**
     * Generate AI description.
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
}
