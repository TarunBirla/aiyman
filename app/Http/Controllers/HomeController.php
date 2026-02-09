<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\OrderItem;

class HomeController extends Controller
{
    public function index()
    {
        // Top selling products (based on order count)
        $topSellingProducts = Product::query()
            ->active()
            ->inStock()
            ->with(['images', 'thumbnail'])
            ->withCount(['approvedReviews as review_count'])
            ->withAvg('approvedReviews as average_rating', 'product_rating')
            ->orderByDesc(
                OrderItem::selectRaw('SUM(quantity)')
                    ->whereColumn('product_id', 'products.id')
                    ->whereHas('order', fn($q) => $q->where('status', 'completed'))
            )
            ->limit(8)
            ->get();

        // Discounted products
        $discountedProducts = Product::active()
            ->inStock()
            ->onSale()
            ->with(['images', 'thumbnail'])
            ->withReviewStats()
            ->limit(8)
            ->get();

        return view('user.home', compact('topSellingProducts', 'discountedProducts'));
    }
}
