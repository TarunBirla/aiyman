<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $user = Auth::guard('user')->user();

        $wishlistItems = $user->wishlists()
            ->with(['product' => function ($query) {
                $query->with(['thumbnail', 'images', 'category', 'vendor']);
            }])
            ->latest()
            ->paginate(12);

        return view('user.dashboard.wishlist', compact('wishlistItems'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = Auth::guard('user')->user();
        $productId = $request->product_id;

        $result = Wishlist::toggle($user->id, $productId);
        $count = Wishlist::getCount($user->id);

        return response()->json([
            'success' => true,
            'added' => $result['added'],
            'message' => $result['message'],
            'count' => $count,
        ]);
    }

    public function remove(Product $product)
    {
        $user = Auth::guard('user')->user();

        Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Removed from wishlist',
                'count' => Wishlist::getCount($user->id),
            ]);
        }

        return back()->with('success', 'Removed from wishlist');
    }

    public function count()
    {
        if (!Auth::guard('user')->check()) {
            return response()->json(['count' => 0]);
        }

        $count = Wishlist::getCount(Auth::guard('user')->id());

        return response()->json(['count' => $count]);
    }

    public function check(Product $product)
    {
        if (!Auth::guard('user')->check()) {
            return response()->json(['in_wishlist' => false]);
        }

        $inWishlist = Wishlist::isInWishlist(Auth::guard('user')->id(), $product->id);

        return response()->json(['in_wishlist' => $inWishlist]);
    }

    public function compare(Request $request)
    {
        $user = Auth::guard('user')->user();

        // Get compare list from session
        $compareIds = session('compare_products', []);

        // Get products for comparison (max 4)
        $compareProducts = collect();
        if (!empty($compareIds)) {
            $compareProducts = Product::with(['category', 'vendor', 'images', 'descriptions', 'approvedReviews'])
                ->whereIn('id', $compareIds)
                ->get();
        }

        // Get all wishlist items for selection
        $wishlistItems = Wishlist::with(['product' => function ($query) {
            $query->with(['category', 'vendor', 'thumbnail']);
        }])
            ->where('user_id', $user->id)
            ->whereHas('product')
            ->latest()
            ->get();

        // Get all unique attributes for comparison
        $comparisonAttributes = $this->getComparisonAttributes($compareProducts);

        return view('user.dashboard.compare', compact(
            'compareProducts',
            'wishlistItems',
            'comparisonAttributes',
            'compareIds'
        ));
    }

    /**
     * Add product to comparison
     */
    public function addToCompare(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $productId = $request->product_id;
        $compareIds = session('compare_products', []);

        // Check if already in compare list
        if (in_array($productId, $compareIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Product already in comparison'
            ]);
        }

        // Max 4 products for comparison
        if (count($compareIds) >= 4) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum 4 products can be compared'
            ]);
        }

        $compareIds[] = $productId;
        session(['compare_products' => $compareIds]);

        return response()->json([
            'success' => true,
            'message' => 'Added to comparison',
            'count' => count($compareIds)
        ]);
    }

    /**
     * Remove product from comparison
     */
    public function removeFromCompare(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer'
        ]);

        $productId = $request->product_id;
        $compareIds = session('compare_products', []);

        $compareIds = array_values(array_filter($compareIds, fn($id) => $id != $productId));
        session(['compare_products' => $compareIds]);

        return response()->json([
            'success' => true,
            'message' => 'Removed from comparison',
            'count' => count($compareIds)
        ]);
    }

    /**
     * Clear all comparison items
     */
    public function clearCompare()
    {
        session()->forget('compare_products');

        return response()->json([
            'success' => true,
            'message' => 'Comparison cleared',
            'count' => 0
        ]);
    }

    /**
     * Get comparison attributes from products
     */
    private function getComparisonAttributes($products)
    {
        if ($products->isEmpty()) {
            return [];
        }

        return [
            'basic' => [
                'category' => 'Category',
                'brand' => 'Brand',
                'manufacturer' => 'Manufacturer',
                'vendor' => 'Sold by',
            ],
            'specifications' => [
                'dosage' => 'Dosage',
                'dosage_form' => 'Form',
                'requires_prescription' => 'Prescription Required',
            ],
            'details' => [
                'ingredients' => 'Ingredients',
                'warnings' => 'Warnings',
                'storage_instructions' => 'Storage',
            ],
        ];
    }

    /**
     * Search products for comparison
     */
    public function searchProducts(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['products' => []]);
        }

        $compareIds = session('compare_products', []);

        $products = Product::with(['thumbnail', 'category'])
            ->active()
            ->inStock()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('brand', 'like', "%{$query}%")
                    ->orWhere('manufacturer', 'like', "%{$query}%")
                    ->orWhere('sku', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get()
            ->map(function ($product) use ($compareIds) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'thumbnail_url' => $product->thumbnail_url ?? asset('assets/images/placeholder-product.png'),
                    'price' => $product->current_price,
                    'formatted_price' => number_format($product->current_price, 0, '.', ' ') . ' UZS',
                    'category' => $product->category?->name,
                    'brand' => $product->brand,
                    'in_compare' => in_array($product->id, $compareIds),
                ];
            });

        return response()->json([
            'products' => $products,
            'compare_count' => count($compareIds)
        ]);
    }
}
