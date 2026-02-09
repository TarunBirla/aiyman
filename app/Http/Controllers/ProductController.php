<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Review;

class ProductController extends Controller
{
    public function index(Request $request, ?Category $category = null)
    {
        // Build base query
        $query = Product::query()
            ->active()
            ->with(['thumbnail', 'images', 'category', 'vendor', 'approvedReviews']);

        // Get all categories for sidebar
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => fn($q) => $q->where('is_active', true)->ordered()])
            ->ordered()
            ->get();

        // Filter by category
        if ($category) {
            $categoryIds = $this->getCategoryWithChildrenIds($category);
            $query->whereIn('category_id', $categoryIds);
        }

        // Price range - get max first
        $maxPriceInDb = (int) (Product::active()->max('price') ?: 1000000);

        $priceRange = [
            'min' => 0,
            'max' => $maxPriceInDb,
        ];

        // Price filter - CAST TO INT
        $priceMin = (int) $request->input('price_min', 0);
        $priceMax = (int) $request->input('price_max', $priceRange['max']);

        if ($priceMin > 0) {
            $query->where('price', '>=', $priceMin);
        }
        if ($priceMax < $priceRange['max']) {
            $query->where('price', '<=', $priceMax);
        }

        if ($request->boolean('on_sale')) {
            $query->whereNotNull('sale_price')
                ->whereColumn('sale_price', '<', 'price')
                ->where(function ($q) {
                    $q->whereNull('sale_starts_at')
                        ->orWhere('sale_starts_at', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('sale_ends_at')
                        ->orWhere('sale_ends_at', '>=', now());
                });
        }

        // Dosage form filter (purpose)
        if ($request->filled('dosage_forms')) {
            $query->whereIn('dosage_form', (array) $request->dosage_forms);
        }

        // Manufacturer filter
        if ($request->filled('manufacturers')) {
            $query->whereIn('manufacturer', (array) $request->manufacturers);
        }

        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Sorting
        switch ($request->input('sort', 'newest')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->withCount('approvedReviews')->orderByDesc('approved_reviews_count');
                break;
            case 'rating':
                $query->withAvg('approvedReviews', 'product_rating')->orderByDesc('approved_reviews_avg_product_rating');
                break;
            default:
                $query->latest();
        }

        // Paginate
        $products = $query->paginate(12)->withQueryString();

        // Get filter options
        $dosageForms = Product::active()
            ->whereNotNull('dosage_form')
            ->distinct()
            ->pluck('dosage_form');

        $manufacturers = Product::active()
            ->whereNotNull('manufacturer')
            ->distinct()
            ->pluck('manufacturer');

        // Subcategories for tabs
        $subcategories = $category
            ? $category->children()->where('is_active', true)->ordered()->get()
            : Category::whereNull('parent_id')->where('is_active', true)->ordered()->take(8)->get();

        // Active filters count
        $activeFiltersCount = 0;
        if ($request->filled('dosage_forms')) $activeFiltersCount += count((array) $request->dosage_forms);
        if ($request->filled('manufacturers')) $activeFiltersCount += count((array) $request->manufacturers);
        if ($priceMin > 0) $activeFiltersCount++;
        if ($priceMax < $priceRange['max']) $activeFiltersCount++;
        if ($request->boolean('on_sale')) $activeFiltersCount++;

        return view('products.index', compact(
            'products',
            'categories',
            'category',
            'subcategories',
            'dosageForms',
            'manufacturers',
            'priceRange',
            'priceMin',
            'priceMax',
            'activeFiltersCount'
        ));
    }

    protected function getCategoryWithChildrenIds(Category $category): array
    {
        $ids = [$category->id];
        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getCategoryWithChildrenIds($child));
        }
        return $ids;
    }

    public function show(Product $product)
    {
        // Ensure product is active and available
        if ($product->status !== 'active') {
            abort(404);
        }

        // Eager load relationships
        $product->load([
            'images' => fn($q) => $q->orderBy('sort_order'),
            'thumbnail',
            'descriptions' => fn($q) => $q->orderBy('sort_order'),
            'category',
            'vendor',
            'approvedReviews' => fn($q) => $q->with('user', 'photos')->latest()->take(4),
        ]);

        // Get review stats
        $reviewCount = $product->review_count;
        $averageRating = $product->average_rating ?? 0;

        // Get similar products (same category)
        $similarProducts = Product::query()
            ->active()
            ->inStock()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->with(['thumbnail', 'images', 'approvedReviews'])
            ->withReviewStats()
            ->inRandomOrder()
            ->take(4)
            ->get();

        // Get recommended products (same vendor or featured)
        $recommendedProducts = Product::query()
            ->active()
            ->inStock()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('vendor_id', $product->vendor_id)
                    ->orWhere('is_featured', true);
            })
            ->whereNotIn('id', $similarProducts->pluck('id'))
            ->with(['thumbnail', 'images', 'approvedReviews'])
            ->withReviewStats()
            ->inRandomOrder()
            ->take(4)
            ->get();

        // All reviews for "See all" (paginated)
        $allReviews = Review::approved()
            ->where('product_id', $product->id)
            ->with('user', 'photos')
            ->latest()
            ->paginate(10);

        return view('products.show', compact(
            'product',
            'reviewCount',
            'averageRating',
            'similarProducts',
            'recommendedProducts',
            'allReviews'
        ));
    }
}
