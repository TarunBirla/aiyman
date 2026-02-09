<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVendorGroup;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    protected function vendor()
    {
        return auth('vendor')->user();
    }

    public function index()
    {
        $vendor = $this->vendor();
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $quickStats = [
            'today_revenue' => OrderVendorGroup::where('vendor_id', $vendor->id)
                ->whereHas('order', fn($q) => $q->whereDate('created_at', $today)
                    ->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->sum('subtotal'),
            'today_orders' => OrderVendorGroup::where('vendor_id', $vendor->id)
                ->whereHas('order', fn($q) => $q->whereDate('created_at', $today))
                ->count(),
            'month_revenue' => OrderVendorGroup::where('vendor_id', $vendor->id)
                ->whereHas('order', fn($q) => $q->where('created_at', '>=', $thisMonth)
                    ->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->sum('subtotal'),
            'month_orders' => OrderVendorGroup::where('vendor_id', $vendor->id)
                ->whereHas('order', fn($q) => $q->where('created_at', '>=', $thisMonth))
                ->count(),
            'low_stock_count' => Product::where('vendor_id', $vendor->id)->lowStock()->count(),
            'total_products' => Product::where('vendor_id', $vendor->id)->where('status', 'active')->count(),
            'average_rating' => round(Review::forVendor($vendor->id)->approved()->avg('product_rating') ?? 0, 1),
            'total_reviews' => Review::forVendor($vendor->id)->approved()->count(),
        ];

        return view('vendor.reports.index', compact('quickStats'));
    }

    public function sales(Request $request)
    {
        $vendor = $this->vendor();
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));
        $groupBy = $request->get('group_by', 'day');

        $dateFormat = match ($groupBy) {
            'week' => '%Y-%u',
            'month' => '%Y-%m',
            default => '%Y-%m-%d',
        };

        // Sales over time for this vendor
        $salesData = OrderVendorGroup::where('vendor_id', $vendor->id)
            ->selectRaw("DATE_FORMAT(order_vendor_groups.created_at, '{$dateFormat}') as period")
            ->selectRaw("COUNT(*) as total_orders")
            ->selectRaw("SUM(CASE WHEN orders.payment_status IN ('paid', 'partially_refunded') THEN order_vendor_groups.subtotal ELSE 0 END) as revenue")
            ->selectRaw("SUM(CASE WHEN orders.payment_status IN ('paid', 'partially_refunded') THEN 1 ELSE 0 END) as paid_orders")
            ->join('orders', 'order_vendor_groups.order_id', '=', 'orders.id')
            ->whereBetween('order_vendor_groups.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        // Summary stats
        $summary = [
            'total_orders' => OrderVendorGroup::where('vendor_id', $vendor->id)
                ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59']))
                ->count(),
            'total_revenue' => OrderVendorGroup::where('vendor_id', $vendor->id)
                ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                    ->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->sum('subtotal'),
            'average_order_value' => OrderVendorGroup::where('vendor_id', $vendor->id)
                ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                    ->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->avg('subtotal') ?? 0,
            'total_items_sold' => OrderItem::where('vendor_id', $vendor->id)
                ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                    ->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->sum('quantity'),
        ];

        // Orders by status for vendor
        $ordersByStatus = OrderVendorGroup::where('vendor_id', $vendor->id)
            ->selectRaw('order_vendor_groups.status, COUNT(*) as count')
            ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59']))
            ->groupBy('order_vendor_groups.status')
            ->pluck('count', 'status')
            ->toArray();

        // Previous period comparison
        $periodDays = Carbon::parse($dateFrom)->diffInDays(Carbon::parse($dateTo)) + 1;
        $previousFrom = Carbon::parse($dateFrom)->subDays($periodDays)->format('Y-m-d');
        $previousTo = Carbon::parse($dateFrom)->subDay()->format('Y-m-d');

        $previousRevenue = OrderVendorGroup::where('vendor_id', $vendor->id)
            ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$previousFrom, $previousTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded']))
            ->sum('subtotal');

        $revenueChange = $previousRevenue > 0
            ? (($summary['total_revenue'] - $previousRevenue) / $previousRevenue) * 100
            : ($summary['total_revenue'] > 0 ? 100 : 0);

        return view('vendor.reports.sales', compact(
            'dateFrom',
            'dateTo',
            'groupBy',
            'salesData',
            'summary',
            'ordersByStatus',
            'revenueChange',
            'previousRevenue'
        ));
    }

    public function topSellers(Request $request)
    {
        $vendor = $this->vendor();
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));
        $limit = (int) $request->get('limit', 20);

        // Top Products for this vendor
        $topProducts = OrderItem::where('order_items.vendor_id', $vendor->id)
            ->select('product_id', 'product_name')
            ->selectRaw('SUM(quantity) as total_quantity, SUM(total_price) as total_revenue, COUNT(DISTINCT order_id) as order_count')
            ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded']))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        // Top Categories for this vendor
        $topCategories = OrderItem::where('order_items.vendor_id', $vendor->id)
            ->select('products.category_id')
            ->selectRaw('categories.name as category_name, SUM(order_items.quantity) as total_quantity, SUM(order_items.total_price) as total_revenue')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded']))
            ->groupBy('products.category_id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        return view('vendor.reports.top-sellers', compact(
            'dateFrom',
            'dateTo',
            'limit',
            'topProducts',
            'topCategories'
        ));
    }

    public function inventory(Request $request)
    {
        $vendor = $this->vendor();
        $filter = $request->get('filter', 'all');
        $categoryId = $request->get('category_id');

        $query = Product::where('vendor_id', $vendor->id)
            ->with(['category:id,name']);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        switch ($filter) {
            case 'low_stock':
                $query->lowStock();
                break;
            case 'out_of_stock':
                $query->outOfStock();
                break;
            case 'expiring':
                $query->expiringSoon(30);
                break;
            case 'expired':
                $query->expired();
                break;
        }

        $products = $query->orderBy('quantity')->paginate(50)->withQueryString();

        // Summary counts for vendor's products only
        $summary = [
            'total_products' => Product::where('vendor_id', $vendor->id)->count(),
            'total_value' => Product::where('vendor_id', $vendor->id)
                ->selectRaw('SUM(price * quantity) as value')->value('value') ?? 0,
            'low_stock' => Product::where('vendor_id', $vendor->id)->lowStock()->count(),
            'out_of_stock' => Product::where('vendor_id', $vendor->id)->outOfStock()->count(),
            'expiring_soon' => Product::where('vendor_id', $vendor->id)->expiringSoon(30)->count(),
            'expired' => Product::where('vendor_id', $vendor->id)->expired()->count(),
        ];

        // Stock by category for vendor
        $stockByCategory = Product::where('vendor_id', $vendor->id)
            ->select('category_id')
            ->selectRaw('SUM(quantity) as total_quantity, SUM(price * quantity) as total_value')
            ->with('category:id,name')
            ->groupBy('category_id')
            ->orderByDesc('total_value')
            ->limit(10)
            ->get();

        // Categories for filter dropdown
        $categories = Category::select('id', 'name')->orderBy('name')->get();

        return view('vendor.reports.inventory', compact(
            'filter',
            'products',
            'summary',
            'stockByCategory',
            'categories',
            'categoryId'
        ));
    }

    public function refunds(Request $request)
    {
        $vendor = $this->vendor();
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));

        // Refunds for vendor's products
        $refundsData = Refund::whereHas('items', fn($q) => $q->where('vendor_id', $vendor->id))
            ->selectRaw("DATE(created_at) as date, COUNT(*) as count, SUM(amount) as total")
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Summary
        $refundsQuery = Refund::whereHas('items', fn($q) => $q->where('vendor_id', $vendor->id))
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59']);

        $summary = [
            'total_refunds' => (clone $refundsQuery)->count(),
            'total_amount' => (clone $refundsQuery)->sum('amount'),
            'completed_amount' => (clone $refundsQuery)->where('status', 'completed')->sum('amount'),
            'pending_count' => (clone $refundsQuery)->pending()->count(),
        ];

        // By status
        $refundsByStatus = Refund::whereHas('items', fn($q) => $q->where('vendor_id', $vendor->id))
            ->selectRaw('status, COUNT(*) as count, SUM(amount) as total')
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // By reason
        $refundsByReason = Refund::whereHas('items', fn($q) => $q->where('vendor_id', $vendor->id))
            ->selectRaw('reason, COUNT(*) as count, SUM(amount) as total')
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->groupBy('reason')
            ->orderByDesc('count')
            ->get();

        // Calculate refund rate
        $totalOrders = OrderVendorGroup::where('vendor_id', $vendor->id)
            ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59']))
            ->count();
        $refundRate = $totalOrders > 0 ? ($summary['total_refunds'] / $totalOrders) * 100 : 0;

        // Recent refunds
        $recentRefunds = Refund::whereHas('items', fn($q) => $q->where('vendor_id', $vendor->id))
            ->with(['order:id,order_number', 'user:id,full_name'])
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->latest()
            ->limit(10)
            ->get();

        return view('vendor.reports.refunds', compact(
            'dateFrom',
            'dateTo',
            'refundsData',
            'summary',
            'refundsByStatus',
            'refundsByReason',
            'refundRate',
            'recentRefunds'
        ));
    }

    public function reviews(Request $request)
    {
        $vendor = $this->vendor();
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));
        $rating = $request->get('rating');

        // Reviews over time (approved only)
        $reviewsData = Review::forVendor($vendor->id)
            ->approved()
            ->selectRaw("DATE(created_at) as date, COUNT(*) as count, AVG(product_rating) as avg_rating")
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Base query for summary (approved only)
        $baseQuery = Review::forVendor($vendor->id)
            ->approved()
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        // Summary stats
        $summary = [
            'total_reviews' => (clone $baseQuery)->count(),
            'average_rating' => round((clone $baseQuery)->avg('product_rating') ?? 0, 1),
            'with_photos' => (clone $baseQuery)->whereHas('photos')->count(),
            'verified_purchases' => (clone $baseQuery)->verifiedPurchase()->count(),
            'responded_count' => (clone $baseQuery)->whereNotNull('vendor_response')->count(),
        ];

        // Response rate
        $summary['response_rate'] = $summary['total_reviews'] > 0
            ? round(($summary['responded_count'] / $summary['total_reviews']) * 100, 1)
            : 0;

        // Rating distribution (approved only)
        $ratingDistribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = Review::forVendor($vendor->id)
                ->approved()
                ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->where('product_rating', $i)
                ->count();
            $ratingDistribution[$i] = [
                'count' => $count,
                'percentage' => $summary['total_reviews'] > 0
                    ? round(($count / $summary['total_reviews']) * 100, 1)
                    : 0,
            ];
        }

        // Top reviewed products (approved only)
        $topReviewedProducts = Review::forVendor($vendor->id)
            ->approved()
            ->select('product_id')
            ->selectRaw('COUNT(*) as review_count, AVG(product_rating) as avg_rating')
            ->whereBetween('reviews.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('product_id')
            ->orderByDesc('review_count')
            ->limit(10)
            ->with('product:id,name,slug')
            ->get();

        // Products needing attention - low ratings (approved only)
        $lowRatedProducts = Review::forVendor($vendor->id)
            ->approved()
            ->select('product_id')
            ->selectRaw('COUNT(*) as review_count, AVG(product_rating) as avg_rating')
            ->whereBetween('reviews.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('product_id')
            ->havingRaw('AVG(product_rating) < 3')
            ->havingRaw('COUNT(*) >= 2')
            ->orderBy('avg_rating')
            ->limit(10)
            ->with('product:id,name,slug')
            ->get();

        // Recent reviews query with filters (approved only)
        $recentReviewsQuery = Review::forVendor($vendor->id)
            ->approved()
            ->with(['product:id,name,slug', 'user:id,full_name', 'photos'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        if ($rating) {
            $recentReviewsQuery->where('product_rating', $rating);
        }

        $recentReviews = $recentReviewsQuery->latest()->limit(15)->get();

        // Previous period comparison
        $periodDays = Carbon::parse($dateFrom)->diffInDays(Carbon::parse($dateTo)) + 1;
        $previousFrom = Carbon::parse($dateFrom)->subDays($periodDays)->format('Y-m-d');
        $previousTo = Carbon::parse($dateFrom)->subDay()->format('Y-m-d');

        $previousAvgRating = Review::forVendor($vendor->id)
            ->approved()
            ->whereBetween('created_at', [$previousFrom . ' 00:00:00', $previousTo . ' 23:59:59'])
            ->avg('product_rating') ?? 0;

        $ratingChange = $previousAvgRating > 0
            ? round($summary['average_rating'] - $previousAvgRating, 2)
            : 0;

        $previousReviewCount = Review::forVendor($vendor->id)
            ->approved()
            ->whereBetween('created_at', [$previousFrom . ' 00:00:00', $previousTo . ' 23:59:59'])
            ->count();

        $reviewCountChange = $previousReviewCount > 0
            ? round((($summary['total_reviews'] - $previousReviewCount) / $previousReviewCount) * 100, 1)
            : ($summary['total_reviews'] > 0 ? 100 : 0);

        return view('vendor.reports.reviews', compact(
            'dateFrom',
            'dateTo',
            'rating',
            'reviewsData',
            'summary',
            'ratingDistribution',
            'topReviewedProducts',
            'lowRatedProducts',
            'recentReviews',
            'ratingChange',
            'reviewCountChange',
            'previousAvgRating'
        ));
    }

    public function wishlist(Request $request)
    {
        $vendor = $this->vendor();
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));

        // Wishlist trend over time
        $wishlistData = Wishlist::select(DB::raw("DATE(wishlists.created_at) as date"), DB::raw('COUNT(*) as count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->where('products.vendor_id', $vendor->id)
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Summary stats
        $baseQuery = Wishlist::whereHas('product', fn($q) => $q->where('vendor_id', $vendor->id))
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        $summary = [
            'total_wishlists' => (clone $baseQuery)->count(),
            'unique_products' => (clone $baseQuery)->distinct('product_id')->count('product_id'),
            'unique_users' => (clone $baseQuery)->distinct('user_id')->count('user_id'),
        ];

        // All-time stats
        $allTimeWishlists = Wishlist::whereHas('product', fn($q) => $q->where('vendor_id', $vendor->id))->count();

        // Most wishlisted products
        $topWishlistedProducts = Wishlist::select('product_id', DB::raw('COUNT(*) as wishlist_count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->where('products.vendor_id', $vendor->id)
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('product_id')
            ->orderByDesc('wishlist_count')
            ->limit(10)
            ->with('product:id,name,slug,price,quantity,low_stock_threshold')
            ->get();

        // High demand, low stock products (opportunity alert)
        $highDemandLowStock = Wishlist::select('product_id', DB::raw('COUNT(*) as wishlist_count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->where('products.vendor_id', $vendor->id)
            ->whereRaw('products.quantity <= products.low_stock_threshold')
            ->groupBy('product_id')
            ->havingRaw('COUNT(*) >= 3')
            ->orderByDesc('wishlist_count')
            ->limit(10)
            ->with('product:id,name,slug,price,quantity,low_stock_threshold')
            ->get();

        // Recent wishlist activity
        $recentWishlists = Wishlist::whereHas('product', fn($q) => $q->where('vendor_id', $vendor->id))
            ->with(['product:id,name,slug,price', 'user:id,full_name'])
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->latest()
            ->limit(15)
            ->get();

        // Previous period comparison
        $periodDays = Carbon::parse($dateFrom)->diffInDays(Carbon::parse($dateTo)) + 1;
        $previousFrom = Carbon::parse($dateFrom)->subDays($periodDays)->format('Y-m-d');
        $previousTo = Carbon::parse($dateFrom)->subDay()->format('Y-m-d');

        $previousWishlists = Wishlist::whereHas('product', fn($q) => $q->where('vendor_id', $vendor->id))
            ->whereBetween('created_at', [$previousFrom . ' 00:00:00', $previousTo . ' 23:59:59'])
            ->count();

        $wishlistChange = $previousWishlists > 0
            ? round((($summary['total_wishlists'] - $previousWishlists) / $previousWishlists) * 100, 1)
            : ($summary['total_wishlists'] > 0 ? 100 : 0);

        return view('vendor.reports.wishlist', compact(
            'dateFrom',
            'dateTo',
            'wishlistData',
            'summary',
            'allTimeWishlists',
            'topWishlistedProducts',
            'highDemandLowStock',
            'recentWishlists',
            'wishlistChange',
            'previousWishlists'
        ));
    }

    public function export(Request $request, $type)
    {
        $vendor = $this->vendor();
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));

        $filename = "{$type}_report_{$dateFrom}_to_{$dateTo}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($type, $dateFrom, $dateTo, $vendor) {
            $file = fopen('php://output', 'w');

            switch ($type) {
                case 'sales':
                    fputcsv($file, ['Date', 'Total Orders', 'Paid Orders', 'Revenue (UZS)']);
                    OrderVendorGroup::where('vendor_id', $vendor->id)
                        ->selectRaw("DATE(order_vendor_groups.created_at) as date, COUNT(*) as orders")
                        ->selectRaw("SUM(CASE WHEN orders.payment_status IN ('paid', 'partially_refunded') THEN order_vendor_groups.subtotal ELSE 0 END) as revenue")
                        ->selectRaw("SUM(CASE WHEN orders.payment_status IN ('paid', 'partially_refunded') THEN 1 ELSE 0 END) as paid")
                        ->join('orders', 'order_vendor_groups.order_id', '=', 'orders.id')
                        ->whereBetween('order_vendor_groups.created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                        ->groupBy('date')
                        ->orderBy('date')
                        ->chunk(100, function ($rows) use ($file) {
                            foreach ($rows as $row) {
                                fputcsv($file, [$row->date, $row->orders, $row->paid, $row->revenue]);
                            }
                        });
                    break;

                case 'products':
                    fputcsv($file, ['Product', 'SKU', 'Category', 'Price', 'Stock', 'Low Stock Threshold', 'Status', 'Expiry Date']);
                    Product::where('vendor_id', $vendor->id)
                        ->with(['category:id,name'])
                        ->chunk(100, function ($products) use ($file) {
                            foreach ($products as $product) {
                                fputcsv($file, [
                                    $product->name,
                                    $product->sku,
                                    $product->category?->name ?? 'N/A',
                                    $product->price,
                                    $product->quantity,
                                    $product->low_stock_threshold,
                                    $product->status,
                                    $product->expiry_date?->format('Y-m-d') ?? 'N/A'
                                ]);
                            }
                        });
                    break;

                case 'orders':
                    fputcsv($file, ['Order #', 'Date', 'Customer', 'Subtotal', 'Status']);
                    Order::with(['user:id,full_name', 'vendorGroups' => fn($q) => $q->where('vendor_id', $vendor->id)])
                        ->whereHas('vendorGroups', fn($q) => $q->where('vendor_id', $vendor->id))
                        ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                        ->orderBy('id')
                        ->chunk(100, function ($orders) use ($file) {
                            foreach ($orders as $order) {
                                $vendorGroup = $order->vendorGroups->first();
                                fputcsv($file, [
                                    $order->order_number,
                                    $order->created_at->format('Y-m-d H:i'),
                                    $order->user?->full_name ?? $order->customer_name ?? 'Guest',
                                    $vendorGroup?->subtotal ?? 0,
                                    $vendorGroup?->status ?? 'N/A'
                                ]);
                            }
                        });
                    break;
                case 'refunds':
                    fputcsv($file, ['Refund #', 'Date', 'Order #', 'Customer', 'Amount', 'Reason', 'Status']);
                    Refund::whereHas('items', fn($q) => $q->where('vendor_id', $vendor->id))
                        ->with(['order:id,order_number', 'user:id,full_name'])
                        ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                        ->chunk(100, function ($refunds) use ($file) {
                            foreach ($refunds as $refund) {
                                fputcsv($file, [
                                    $refund->refund_number,
                                    $refund->created_at->format('Y-m-d H:i'),
                                    $refund->order?->order_number ?? 'N/A',
                                    $refund->user?->full_name ?? 'N/A',
                                    $refund->amount,
                                    $refund->reason,
                                    $refund->status
                                ]);
                            }
                        });
                    break;

                case 'reviews':
                    fputcsv($file, ['Date', 'Product', 'Customer', 'Rating', 'Comment', 'Advantages', 'Disadvantages', 'Verified Purchase', 'Vendor Response']);
                    Review::forVendor($vendor->id)
                        ->approved()
                        ->with(['product:id,name', 'user:id,full_name'])
                        ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                        ->chunk(100, function ($reviews) use ($file) {
                            foreach ($reviews as $review) {
                                fputcsv($file, [
                                    $review->created_at->format('Y-m-d H:i'),
                                    $review->product?->name ?? 'N/A',
                                    $review->reviewer_name,
                                    $review->product_rating,
                                    $review->comment ?? '',
                                    $review->advantages ?? '',
                                    $review->disadvantages ?? '',
                                    $review->is_verified_purchase ? 'Yes' : 'No',
                                    $review->vendor_response ?? ''
                                ]);
                            }
                        });
                    break;

                case 'wishlist':
                    fputcsv($file, ['Date', 'Product', 'Product SKU', 'Customer', 'Price']);
                    Wishlist::whereHas('product', fn($q) => $q->where('vendor_id', $vendor->id))
                        ->with(['product:id,name,sku,price', 'user:id,full_name'])
                        ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                        ->orderBy('created_at', 'desc')
                        ->chunk(100, function ($wishlists) use ($file) {
                            foreach ($wishlists as $wishlist) {
                                fputcsv($file, [
                                    $wishlist->created_at->format('Y-m-d H:i'),
                                    $wishlist->product?->name ?? 'N/A',
                                    $wishlist->product?->sku ?? 'N/A',
                                    $wishlist->user?->full_name ?? 'N/A',
                                    $wishlist->product?->price ?? 0
                                ]);
                            }
                        });
                    break;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
