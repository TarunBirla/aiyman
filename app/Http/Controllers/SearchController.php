<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = trim($request->input('q', ''));
        
        if (strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'query' => $query,
                'products' => [],
                'categories' => [],
                'vendors' => [],
            ]);
        }

        $products = Product::query()
            ->active()
            ->inStock()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('short_description', 'like', "%{$query}%")
                    ->orWhere('sku', 'like', "%{$query}%")
                    ->orWhere('brand', 'like', "%{$query}%");
            })
            ->with(['thumbnail', 'images'])
            ->take(5)
            ->get()
            ->map(fn($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => number_format($product->current_price, 0, '', ' ') . ' UZS',
                'image' => $product->thumbnail_url ?? asset('images/placeholder-product.png'),
                'url' => route('product.show', $product->slug),
            ]);

        $categories = Category::query()
            ->where('is_active', true)
            ->where('name', 'like', "%{$query}%")
            ->take(3)
            ->get()
            ->map(fn($category) => [
                'id' => $category->id,
                'name' => $category->name,
                'url' => route('products.category', $category->slug),
            ]);

        $vendors = Vendor::query()
            ->where('status', 'approved')
            ->where('business_name', 'like', "%{$query}%")
            ->take(3)
            ->get()
            ->map(fn($vendor) => [
                'id' => $vendor->id,
                'name' => $vendor->business_name,
                'logo' => $vendor->logo_url,
                'url' => route('vendor.show', $vendor->slug),
            ]);

        return response()->json([
            'success' => true,
            'query' => $query,
            'products' => $products,
            'categories' => $categories,
            'vendors' => $vendors,
            'has_results' => $products->count() > 0 || $categories->count() > 0 || $vendors->count() > 0,
            'search_url' => route('search.results', ['q' => $query]),
        ]);
    }

    public function results(Request $request)
    {
        $query = trim($request->input('q', ''));
        $products = collect();

        if (strlen($query) >= 2) {
            $products = Product::query()
                ->active()
                ->inStock()
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('short_description', 'like', "%{$query}%")
                        ->orWhere('sku', 'like', "%{$query}%")
                        ->orWhere('brand', 'like', "%{$query}%");
                })
                ->with(['thumbnail', 'images', 'approvedReviews'])
                ->paginate(20);
        }

        return view('search.results', compact('query', 'products'));
    }
}