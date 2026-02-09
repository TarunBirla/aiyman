<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVendorGroup;
use App\Models\Refund;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic Stats
        $stats = [
            'total_vendors' => Vendor::count(),
            'approved_vendors' => Vendor::approved()->count(),
            'pending_vendors' => Vendor::pending()->count(),

            'total_products' => Product::count(),
            'active_products' => Product::active()->count(),
            'low_stock_products' => Product::lowStock()->count(),
            'out_of_stock_products' => Product::outOfStock()->count(),

            'total_orders' => Order::count(),
            'pending_orders' => Order::pending()->count(),
            'processing_orders' => Order::ofStatus('processing')->count(),
            'completed_orders' => Order::ofStatus('completed')->count(),

            'total_users' => User::count(),
            'active_users' => User::active()->count(),

            'pending_refunds' => Refund::pending()->count(),
            'total_refunds' => Refund::count(),

            // Review Stats
            'total_reviews' => Review::count(),
            'pending_reviews' => Review::pending()->count(),
            'approved_reviews' => Review::approved()->count(),
            'rejected_reviews' => Review::rejected()->count(),
            'average_rating' => round(Review::approved()->avg('product_rating') ?? 0, 1),
        ];

        // Revenue Stats
        $revenue = [
            'total' => Order::whereIn('payment_status', ['paid', 'partially_refunded'])
                ->sum('total_amount'),
            'this_month' => Order::whereIn('payment_status', ['paid', 'partially_refunded'])
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->sum('total_amount'),
            'last_month' => Order::whereIn('payment_status', ['paid', 'partially_refunded'])
                ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                ->whereYear('created_at', Carbon::now()->subMonth()->year)
                ->sum('total_amount'),
            'today' => Order::whereIn('payment_status', ['paid', 'partially_refunded'])
                ->whereDate('created_at', Carbon::today())
                ->sum('total_amount'),
        ];

        // Recent Orders
        $recentOrders = Order::with(['user', 'vendorGroups.vendor'])
            ->latest()
            ->take(5)
            ->get();

        // Orders Requiring Attention (pending or need action)
        $pendingOrders = Order::with(['user'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest()
            ->take(5)
            ->get();

        // Pending Refunds
        $pendingRefunds = Refund::with(['order', 'user'])
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        // Pending Reviews
        $pendingReviews = Review::with(['user', 'product', 'photos'])
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        // Pending Vendor Approvals
        $pendingVendors = Vendor::pending()
            ->latest()
            ->take(5)
            ->get();

        // Low Stock Products
        $lowStockProducts = Product::with('vendor')
            ->lowStock()
            ->take(5)
            ->get();

        // Order Status Distribution
        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Orders by Type
        $ordersByType = Order::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        // Review Rating Distribution
        $reviewsByRating = Review::approved()
            ->selectRaw('product_rating, COUNT(*) as count')
            ->groupBy('product_rating')
            ->pluck('count', 'product_rating')
            ->toArray();

        // Monthly Orders (last 6 months)
        $monthlyOrders = Order::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count, SUM(total_amount) as revenue')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'revenue',
            'recentOrders',
            'pendingOrders',
            'pendingRefunds',
            'pendingReviews',
            'pendingVendors',
            'lowStockProducts',
            'ordersByStatus',
            'ordersByType',
            'reviewsByRating',
            'monthlyOrders'
        ));
    }
}
