<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function index(Request $request, Product $product)
    {
        // Ensure product is active
        if ($product->status !== 'active') {
            abort(404);
        }

        $query = $product->reviews()
            ->with(['user', 'photos'])
            ->approved();

        // Filter: Only with photos
        if ($request->boolean('with_photos')) {
            $query->whereHas('photos');
        }

        // Filter: By rating
        if ($request->filled('rating') && in_array($request->rating, [1, 2, 3, 4, 5])) {
            $query->where('product_rating', $request->rating);
        }

        // Sort
        $sort = $request->get('sort', 'popular');
        switch ($sort) {
            case 'new':
                $query->latest();
                break;
            case 'high':
                $query->orderBy('product_rating', 'desc')->latest();
                break;
            case 'low':
                $query->orderBy('product_rating', 'asc')->latest();
                break;
            case 'popular':
            default:
                // Popular could be based on helpfulness votes or just latest
                $query->latest();
                break;
        }

        // Paginate for load more functionality
        $perPage = 10;
        $reviews = $query->paginate($perPage);

        // Get rating statistics
        $ratingStats = $this->getRatingStats($product);

        // Get total orders count (approximate from order items)
        $ordersCount = $product->orderItems()
            ->whereHas('order', fn($q) => $q->whereIn('status', ['delivered', 'completed']))
            ->distinct('order_id')
            ->count('order_id');

        // Load product with necessary relations
        $product->load(['thumbnail', 'images', 'vendor']);

        // For AJAX requests (load more)
        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.reviews-list', compact('reviews'))->render(),
                'hasMore' => $reviews->hasMorePages(),
                'nextPage' => $reviews->currentPage() + 1,
            ]);
        }

        return view('products.reviews', compact(
            'product',
            'reviews',
            'ratingStats',
            'ordersCount',
            'sort'
        ));
    }

    private function getRatingStats(Product $product): array
    {
        $stats = [
            'average' => 0,
            'total' => 0,
            'breakdown' => [
                5 => 0,
                4 => 0,
                3 => 0,
                2 => 0,
                1 => 0,
            ],
        ];

        $reviews = $product->reviews()->approved()->get();
        $stats['total'] = $reviews->count();

        if ($stats['total'] > 0) {
            $stats['average'] = round($reviews->avg('product_rating'), 1);

            foreach ($reviews as $review) {
                $rating = $review->product_rating;
                if (isset($stats['breakdown'][$rating])) {
                    $stats['breakdown'][$rating]++;
                }
            }
        }

        return $stats;
    }
}
