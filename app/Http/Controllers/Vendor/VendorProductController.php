<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductDescription;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VendorProductController extends Controller
{
    public function index(Request $request)
    {
        $vendor = auth('vendor')->user();
        $query = Product::with(['vendor', 'category', 'thumbnail']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('manufacturer', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $query->where('vendor_id', $vendor->id);

        if ($request->filled('stock')) {
            match ($request->stock) {
                'in_stock' => $query->where('quantity', '>', 0),
                'low_stock' => $query->lowStock(),
                'out_of_stock' => $query->outOfStock(),
                default => null,
            };
        }

        if ($request->filled('expiry')) {
            match ($request->expiry) {
                'expired' => $query->expired(),
                'expiring_soon' => $query->expiringSoon(),
                default => null,
            };
        }

        if ($request->boolean('prescription_only')) {
            $query->where('requires_prescription', true);
        }

        $products = $query->latest()->paginate(20)->withQueryString();

        // For filters
        $categories = Category::active()->ordered()->get();
        $vendors = Vendor::where('status', 'approved')->get();

        return view('vendor.products.index', compact('products', 'categories', 'vendors'));
    }

    public function create(Request $request)
    {
        $vendor = auth('vendor')->user();
        $categories = Category::with('children')->whereNull('parent_id')->active()->ordered()->get();

        // Handle duplication - ONLY from their own products
        $duplicate = null;
        if ($request->has('duplicate')) {
            $duplicate = Product::with('descriptions', 'images')
                ->where('vendor_id', $vendor->id)
                ->find($request->duplicate);
        }

        return view('vendor.products.create', compact('categories', 'duplicate'));
    }

    public function store(Request $request)
    {
        $vendor = auth('vendor')->user();

        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'sale_starts_at' => 'nullable|date',
            'sale_ends_at' => 'nullable|date|after:sale_starts_at',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'integer|min:0',
            'expiry_date' => 'nullable|date|after:today',
            'dosage' => 'nullable|string|max:100',
            'dosage_form' => 'nullable|string|in:' . implode(',', array_keys(Product::DOSAGE_FORMS)),
            'manufacturer' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'requires_prescription' => 'boolean',
            'ingredients' => 'nullable|string',
            'warnings' => 'nullable|string',
            'storage_instructions' => 'nullable|string',
            'status' => 'required|in:draft,pending',
            'is_featured' => 'boolean',
            // Images
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'thumbnail_index' => 'nullable|integer|min:0',
            // Descriptions
            'descriptions' => 'nullable|array',
            'descriptions.*.title' => 'required_with:descriptions|string|max:255',
            'descriptions.*.content' => 'required_with:descriptions|string',
        ]);

        $validated['requires_prescription'] = $request->boolean('requires_prescription');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['vendor_id'] = $vendor->id;

        DB::beginTransaction();

        try {
            $product = Product::create($validated);

            // Handle images
            if ($request->hasFile('images')) {
                $thumbnailIndex = $request->input('thumbnail_index', 0);

                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products/' . $product->id, 'public');

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_thumbnail' => $index == $thumbnailIndex,
                        'sort_order' => $index,
                    ]);
                }
            }

            // Handle descriptions
            if ($request->filled('descriptions')) {
                foreach ($request->descriptions as $index => $desc) {
                    if (!empty($desc['title']) && !empty($desc['content'])) {
                        ProductDescription::create([
                            'product_id' => $product->id,
                            'title' => $desc['title'],
                            'content' => $desc['content'],
                            'sort_order' => $index,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('vendor.products.index')
                ->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create product: ' . $e->getMessage());
        }
    }

    public function show(Product $product)
    {
        $vendor = auth('vendor')->user();

        if ($product->vendor_id != $vendor->id) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Unauthorized.');
        }
        $product->load(['vendor', 'category', 'images', 'descriptions']);

        return view('vendor.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $vendor = auth('vendor')->user();

        if ($product->vendor_id != $vendor->id) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Unauthorized.');
        }

        $product->load(['images', 'descriptions']);
        $categories = Category::with('children')->whereNull('parent_id')->active()->ordered()->get();
        $vendors = Vendor::where('status', 'approved')->orderBy('business_name')->get();

        return view('vendor.products.edit', compact('product', 'categories', 'vendors'));
    }

    public function update(Request $request, Product $product)
    {
        $vendor = auth('vendor')->user();

        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'sale_starts_at' => 'nullable|date',
            'sale_ends_at' => 'nullable|date|after:sale_starts_at',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'integer|min:0',
            'expiry_date' => 'nullable|date',
            'dosage' => 'nullable|string|max:100',
            'dosage_form' => 'nullable|string|in:' . implode(',', array_keys(Product::DOSAGE_FORMS)),
            'manufacturer' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'requires_prescription' => 'boolean',
            'ingredients' => 'nullable|string',
            'warnings' => 'nullable|string',
            'storage_instructions' => 'nullable|string',
            'status' => 'required|in:draft,active,inactive',
            'is_featured' => 'boolean',
            // Descriptions
            'descriptions' => 'nullable|array',
            'descriptions.*.id' => 'nullable|exists:product_descriptions,id',
            'descriptions.*.title' => 'required_with:descriptions|string|max:255',
            'descriptions.*.content' => 'required_with:descriptions|string',
        ]);

        $validated['requires_prescription'] = $request->boolean('requires_prescription');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['vendor_id'] = $vendor->id;

        DB::beginTransaction();

        try {
            $product->update($validated);

            // Handle descriptions - sync
            if ($request->has('descriptions')) {
                $existingIds = [];

                foreach ($request->descriptions as $index => $desc) {
                    if (!empty($desc['title']) && !empty($desc['content'])) {
                        if (!empty($desc['id'])) {
                            // Update existing
                            ProductDescription::where('id', $desc['id'])
                                ->where('product_id', $product->id)
                                ->update([
                                    'title' => $desc['title'],
                                    'content' => $desc['content'],
                                    'sort_order' => $index,
                                ]);
                            $existingIds[] = $desc['id'];
                        } else {
                            // Create new
                            $newDesc = ProductDescription::create([
                                'product_id' => $product->id,
                                'title' => $desc['title'],
                                'content' => $desc['content'],
                                'sort_order' => $index,
                            ]);
                            $existingIds[] = $newDesc->id;
                        }
                    }
                }

                // Delete removed descriptions
                $product->descriptions()->whereNotIn('id', $existingIds)->delete();
            } else {
                $product->descriptions()->delete();
            }

            DB::commit();

            return redirect()->route('vendor.products.index')
                ->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        $vendor = auth('vendor')->user();

        if ($product->vendor_id != $vendor->id) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Unauthorized.');
        }

        // Delete all images from storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    // Image Management
    public function uploadImages(Request $request, Product $product)
    {
        $vendor = auth('vendor')->user();

        if ($product->vendor_id != $vendor->id) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Unauthorized.');
        }

        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $lastOrder = $product->images()->max('sort_order') ?? -1;

        foreach ($request->file('images') as $image) {
            $path = $image->store('products/' . $product->id, 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_thumbnail' => false,
                'sort_order' => ++$lastOrder,
            ]);
        }

        return back()->with('success', 'Images uploaded successfully.');
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        $vendor = auth('vendor')->user();

        if ($product->vendor_id != $vendor->id) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Unauthorized.');
        }

        if ($image->product_id !== $product->id) {
            abort(403);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        // If deleted image was thumbnail, set first image as thumbnail
        if ($image->is_thumbnail) {
            $product->images()->first()?->update(['is_thumbnail' => true]);
        }

        return back()->with('success', 'Image deleted successfully.');
    }

    public function setThumbnail(Product $product, ProductImage $image)
    {
        $vendor = auth('vendor')->user();

        if ($product->vendor_id != $vendor->id) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Unauthorized.');
        }

        if ($image->product_id !== $product->id) {
            abort(403);
        }

        // Remove thumbnail from all images
        $product->images()->update(['is_thumbnail' => false]);

        // Set new thumbnail
        $image->update(['is_thumbnail' => true]);

        return back()->with('success', 'Thumbnail updated successfully.');
    }

    public function reorderImages(Request $request, Product $product)
    {
        $vendor = auth('vendor')->user();

        if ($product->vendor_id != $vendor->id) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Unauthorized.');
        }

        $request->validate([
            'images' => 'required|array',
            'images.*' => 'exists:product_images,id',
        ]);

        foreach ($request->images as $index => $imageId) {
            ProductImage::where('id', $imageId)
                ->where('product_id', $product->id)
                ->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    // Bulk Actions
    public function bulkAction(Request $request)
    {
        $vendor = auth('vendor')->user();

        $request->validate([
            'action' => 'required|in:activate,deactivate,delete,feature,unfeature',
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
        ]);

        $products = Product::whereIn('id', $request->products)->where('vendor_id', $vendor->id);

        switch ($request->action) {
            case 'activate':
                $products->update(['status' => 'active']);
                $message = 'Products activated successfully.';
                break;
            case 'deactivate':
                $products->update(['status' => 'inactive']);
                $message = 'Products deactivated successfully.';
                break;
            case 'feature':
                $products->update(['is_featured' => true]);
                $message = 'Products featured successfully.';
                break;
            case 'unfeature':
                $products->update(['is_featured' => false]);
                $message = 'Products unfeatured successfully.';
                break;
            case 'delete':
                foreach ($products->get() as $product) {
                    foreach ($product->images as $image) {
                        Storage::disk('public')->delete($image->image_path);
                    }
                    $product->delete();
                }
                $message = 'Products deleted successfully.';
                break;
        }

        return back()->with('success', $message);
    }

    public function toggleStatus(Product $product)
    {
        $vendor = auth('vendor')->user();

        if ($product->vendor_id != $vendor->id) {
            return redirect()->route('vendor.products.index')
                ->with('error', 'Unauthorized.');
        }

        $newStatus = $product->status === 'active' ? 'inactive' : 'active';
        $product->update(['status' => $newStatus]);

        return back()->with('success', 'Product status updated.');
    }
}
