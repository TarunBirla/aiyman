<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\OrderVendorGroup;
use App\Models\OrderItem;
use App\Models\Refund;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $vendor = Auth::guard('vendor')->user();
        $vendorId = $vendor->id;

        // Product Stats
        $productStats = [
            'total' => Product::where('vendor_id', $vendorId)->count(),
            'active' => Product::where('vendor_id', $vendorId)->active()->count(),
            'inactive' => Product::where('vendor_id', $vendorId)->where('status', 'inactive')->count(),
            'pending' => Product::where('vendor_id', $vendorId)->where('status', 'pending')->count(),
            'low_stock' => Product::where('vendor_id', $vendorId)->lowStock()->count(),
            'out_of_stock' => Product::where('vendor_id', $vendorId)->outOfStock()->count(),
            'expiring_soon' => Product::where('vendor_id', $vendorId)->expiringSoon()->count(),
        ];

        // Order Stats (via OrderVendorGroup)
        $orderStats = [
            'total' => OrderVendorGroup::where('vendor_id', $vendorId)->count(),
            'pending' => OrderVendorGroup::where('vendor_id', $vendorId)->where('status', 'pending')->count(),
            'processing' => OrderVendorGroup::where('vendor_id', $vendorId)->where('status', 'processing')->count(),
            'ready' => OrderVendorGroup::where('vendor_id', $vendorId)->where('status', 'ready')->count(),
            'ready_for_pickup' => OrderVendorGroup::where('vendor_id', $vendorId)->where('pickup_status', 'ready_for_pickup')->count(),
            'delivered' => OrderVendorGroup::where('vendor_id', $vendorId)->where('status', 'delivered')->count(),
            'cancelled' => OrderVendorGroup::where('vendor_id', $vendorId)->where('status', 'cancelled')->count(),
        ];

        // Revenue Stats
        $revenue = [
            'total' => OrderVendorGroup::where('vendor_id', $vendorId)
                ->whereHas('order', fn($q) => $q->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->sum('subtotal'),
            'this_month' => OrderVendorGroup::where('vendor_id', $vendorId)
                ->whereHas('order', fn($q) => $q->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->sum('subtotal'),
            'last_month' => OrderVendorGroup::where('vendor_id', $vendorId)
                ->whereHas('order', fn($q) => $q->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                ->whereYear('created_at', Carbon::now()->subMonth()->year)
                ->sum('subtotal'),
            'today' => OrderVendorGroup::where('vendor_id', $vendorId)
                ->whereHas('order', fn($q) => $q->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->whereDate('created_at', Carbon::today())
                ->sum('subtotal'),
        ];

        // Refund Stats
        $refundStats = [
            'total' => Refund::forVendor($vendorId)->count(),
            'pending' => Refund::forVendor($vendorId)->pending()->count(),
            'approved' => Refund::forVendor($vendorId)->ofStatus('approved')->count(),
            'completed' => Refund::forVendor($vendorId)->ofStatus('completed')->count(),
        ];

        // Review Stats (only approved reviews are visible to vendors)
        $reviewStats = [
            'total' => Review::forVendor($vendorId)->approved()->count(),
            'awaiting_response' => Review::forVendor($vendorId)
                ->approved()
                ->whereNull('vendor_response')
                ->count(),
            'responded' => Review::forVendor($vendorId)
                ->approved()
                ->whereNotNull('vendor_response')
                ->count(),
            'average_rating' => round(Review::forVendor($vendorId)->approved()->avg('product_rating') ?? 0, 1),
            'this_month' => Review::forVendor($vendorId)
                ->approved()
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
        ];

        // Rating Distribution
        $reviewsByRating = Review::forVendor($vendorId)
            ->approved()
            ->selectRaw('product_rating, COUNT(*) as count')
            ->groupBy('product_rating')
            ->pluck('count', 'product_rating')
            ->toArray();

        // Recent Orders
        $recentOrders = OrderVendorGroup::with(['order.user', 'order.deliveryAddress'])
            ->where('vendor_id', $vendorId)
            ->latest()
            ->take(5)
            ->get();

        // Orders Needing Action
        $pendingOrders = OrderVendorGroup::with(['order.user'])
            ->where('vendor_id', $vendorId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest()
            ->take(5)
            ->get();

        // Pending Refunds
        $pendingRefunds = Refund::with(['order', 'user'])
            ->forVendor($vendorId)
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        // Reviews Awaiting Response
        $reviewsAwaitingResponse = Review::with(['user', 'product', 'photos'])
            ->forVendor($vendorId)
            ->approved()
            ->whereNull('vendor_response')
            ->latest()
            ->take(5)
            ->get();

        // Recent Reviews (all)
        $recentReviews = Review::with(['user', 'product', 'photos'])
            ->forVendor($vendorId)
            ->approved()
            ->latest()
            ->take(5)
            ->get();

        // Low Stock Products
        $lowStockProducts = Product::where('vendor_id', $vendorId)
            ->lowStock()
            ->take(5)
            ->get();

        // Expiring Soon Products
        $expiringSoonProducts = Product::where('vendor_id', $vendorId)
            ->expiringSoon()
            ->take(5)
            ->get();

        // Calculate percentage change
        $revenueChange = $revenue['last_month'] > 0
            ? (($revenue['this_month'] - $revenue['last_month']) / $revenue['last_month']) * 100
            : 0;

        return view('vendor.dashboard', compact(
            'vendor',
            'productStats',
            'orderStats',
            'revenue',
            'revenueChange',
            'refundStats',
            'reviewStats',
            'reviewsByRating',
            'recentOrders',
            'pendingOrders',
            'pendingRefunds',
            'reviewsAwaitingResponse',
            'recentReviews',
            'lowStockProducts',
            'expiringSoonProducts'
        ));
    }
}
