<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVendorGroup;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Review;
use App\Models\User;
use App\Models\Refund;
use App\Models\Wishlist;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $quickStats = [
            'today_revenue' => Order::whereDate('created_at', $today)
                ->whereIn('payment_status', ['paid', 'partially_refunded'])
                ->sum('total_amount'),
            'today_orders' => Order::whereDate('created_at', $today)->count(),
            'month_revenue' => Order::where('created_at', '>=', $thisMonth)
                ->whereIn('payment_status', ['paid', 'partially_refunded'])
                ->sum('total_amount'),
            'month_orders' => Order::where('created_at', '>=', $thisMonth)->count(),
            'low_stock_count' => Product::lowStock()->count(),
            'pending_refunds' => Refund::pending()->count(),
            'pending_reviews' => Review::pending()->count(),
        ];

        return view('admin.reports.index', compact('quickStats'));
    }

    public function sales(Request $request)
    {
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));
        $groupBy = $request->get('group_by', 'day');

        $dateFormat = match ($groupBy) {
            'week' => '%Y-%u',
            'month' => '%Y-%m',
            default => '%Y-%m-%d',
        };

        $salesData = Order::selectRaw("DATE_FORMAT(created_at, '{$dateFormat}') as period, 
                COUNT(*) as total_orders,
                SUM(CASE WHEN payment_status IN ('paid', 'partially_refunded') THEN total_amount ELSE 0 END) as revenue,
                SUM(CASE WHEN payment_status IN ('paid', 'partially_refunded') THEN 1 ELSE 0 END) as paid_orders")
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $summary = [
            'total_orders' => Order::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])->count(),
            'total_revenue' => Order::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded'])
                ->sum('total_amount'),
            'average_order_value' => Order::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded'])
                ->avg('total_amount') ?? 0,
            'total_items_sold' => OrderItem::whereHas('order', fn($q) =>
            $q->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded']))
                ->sum('quantity'),
        ];

        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $ordersByType = Order::selectRaw('type, COUNT(*) as count')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        $paymentMethods = Order::selectRaw('payment_method_code, COUNT(*) as count, SUM(total_amount) as total')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->whereIn('payment_status', ['paid', 'partially_refunded'])
            ->groupBy('payment_method_code')
            ->get();

        $periodDays = Carbon::parse($dateFrom)->diffInDays(Carbon::parse($dateTo)) + 1;
        $previousFrom = Carbon::parse($dateFrom)->subDays($periodDays)->format('Y-m-d');
        $previousTo = Carbon::parse($dateFrom)->subDay()->format('Y-m-d');

        $previousRevenue = Order::whereBetween('created_at', [$previousFrom . ' 00:00:00', $previousTo . ' 23:59:59'])
            ->whereIn('payment_status', ['paid', 'partially_refunded'])
            ->sum('total_amount');

        $revenueChange = $previousRevenue > 0
            ? (($summary['total_revenue'] - $previousRevenue) / $previousRevenue) * 100
            : ($summary['total_revenue'] > 0 ? 100 : 0);

        return view('admin.reports.sales', compact(
            'dateFrom',
            'dateTo',
            'groupBy',
            'salesData',
            'summary',
            'ordersByStatus',
            'ordersByType',
            'paymentMethods',
            'revenueChange',
            'previousRevenue'
        ));
    }

    public function topSellers(Request $request)
    {
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));
        $limit = (int) $request->get('limit', 20);

        // Top Products - load product with thumbnail for images
        $topProducts = OrderItem::select('product_id', 'product_name')
            ->selectRaw('SUM(quantity) as total_quantity, SUM(total_price) as total_revenue, COUNT(DISTINCT order_id) as order_count')
            ->whereHas('order', fn($q) =>
            $q->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded']))
            ->with(['product' => fn($q) => $q->select('id', 'name', 'slug')->with('thumbnail')])
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        // Top Vendors
        $topVendors = OrderVendorGroup::select('vendor_id')
            ->selectRaw('SUM(subtotal) as total_revenue, COUNT(*) as order_count')
            ->whereHas('order', fn($q) =>
            $q->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded']))
            ->with('vendor:id,business_name,logo')
            ->groupBy('vendor_id')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        // Top Categories
        $topCategories = OrderItem::select('products.category_id')
            ->selectRaw('categories.name as category_name, SUM(order_items.quantity) as total_quantity, SUM(order_items.total_price) as total_revenue')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereHas('order', fn($q) =>
            $q->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded']))
            ->groupBy('products.category_id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        // Top Customers
        $topCustomers = Order::select('user_id')
            ->selectRaw('COUNT(*) as order_count, SUM(total_amount) as total_spent')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->whereIn('payment_status', ['paid', 'partially_refunded'])
            ->whereNotNull('user_id')
            ->with('user:id,full_name,phone,email')
            ->groupBy('user_id')
            ->orderByDesc('total_spent')
            ->limit($limit)
            ->get();

        return view('admin.reports.top-sellers', compact(
            'dateFrom',
            'dateTo',
            'limit',
            'topProducts',
            'topVendors',
            'topCategories',
            'topCustomers'
        ));
    }

    public function inventory(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $vendorId = $request->get('vendor_id');
        $categoryId = $request->get('category_id');

        // Include thumbnail relationship for product images
        $query = Product::with(['vendor:id,business_name', 'category:id,name', 'thumbnail']);

        if ($vendorId) {
            $query->where('vendor_id', $vendorId);
        }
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

        // Summary counts
        $summary = [
            'total_products' => Product::count(),
            'total_value' => Product::selectRaw('SUM(price * quantity) as value')->value('value') ?? 0,
            'low_stock' => Product::lowStock()->count(),
            'out_of_stock' => Product::outOfStock()->count(),
            'expiring_soon' => Product::expiringSoon(30)->count(),
            'expired' => Product::expired()->count(),
        ];

        // Stock by category - use subquery for better performance
        $stockByCategory = DB::table('products')
            ->select('products.category_id', 'categories.name as category_name')
            ->selectRaw('SUM(products.quantity) as total_quantity, SUM(products.price * products.quantity) as total_value')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereNull('products.deleted_at')
            ->groupBy('products.category_id', 'categories.name')
            ->orderByDesc('total_value')
            ->limit(10)
            ->get();

        // Stock by vendor - use subquery for better performance
        $stockByVendor = DB::table('products')
            ->select('products.vendor_id', 'vendors.business_name')
            ->selectRaw('SUM(products.quantity) as total_quantity, SUM(products.price * products.quantity) as total_value, COUNT(*) as product_count')
            ->join('vendors', 'products.vendor_id', '=', 'vendors.id')
            ->whereNull('products.deleted_at')
            ->groupBy('products.vendor_id', 'vendors.business_name')
            ->orderByDesc('total_value')
            ->limit(10)
            ->get();

        $vendors = Vendor::approved()->select('id', 'business_name')->orderBy('business_name')->get();
        $categories = Category::select('id', 'name')->orderBy('name')->get();

        return view('admin.reports.inventory', compact(
            'filter',
            'products',
            'summary',
            'stockByCategory',
            'stockByVendor',
            'vendors',
            'categories',
            'vendorId',
            'categoryId'
        ));
    }

    public function vendors(Request $request)
    {
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));

        // Get vendor IDs with their order stats in one query
        $vendorOrderStats = OrderVendorGroup::select('vendor_id')
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw('SUM(CASE WHEN orders.payment_status IN ("paid", "partially_refunded") THEN order_vendor_groups.subtotal ELSE 0 END) as total_revenue')
            ->join('orders', 'order_vendor_groups.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('vendor_id')
            ->get()
            ->keyBy('vendor_id');

        $vendorPerformance = Vendor::approved()
            ->withCount(['products' => fn($q) => $q->where('status', 'active')])
            ->withCount(['products as low_stock_count' => fn($q) => $q->lowStock()])
            ->get()
            ->map(function ($vendor) use ($vendorOrderStats) {
                $stats = $vendorOrderStats->get($vendor->id);
                $vendor->total_orders = $stats?->total_orders ?? 0;
                $vendor->total_revenue = $stats?->total_revenue ?? 0;
                return $vendor;
            })
            ->sortByDesc('total_revenue')
            ->values();

        $summary = [
            'total_vendors' => Vendor::count(),
            'approved_vendors' => Vendor::approved()->count(),
            'pending_vendors' => Vendor::pending()->count(),
            'total_revenue' => $vendorPerformance->sum('total_revenue'),
            'total_orders' => $vendorPerformance->sum('total_orders'),
        ];

        $newVendors = Vendor::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])->count();

        return view('admin.reports.vendors', compact(
            'dateFrom',
            'dateTo',
            'vendorPerformance',
            'summary',
            'newVendors'
        ));
    }

    public function refunds(Request $request)
    {
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));

        $refundsData = Refund::selectRaw("DATE(created_at) as date, COUNT(*) as count, SUM(amount) as total")
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $summary = [
            'total_refunds' => Refund::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])->count(),
            'total_amount' => Refund::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])->sum('amount'),
            'completed_amount' => Refund::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->where('status', 'completed')->sum('amount'),
            'pending_count' => Refund::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->pending()->count(),
        ];

        $refundsByStatus = Refund::selectRaw('status, COUNT(*) as count, SUM(amount) as total')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $refundsByReason = Refund::selectRaw('reason, COUNT(*) as count, SUM(amount) as total')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('reason')
            ->orderByDesc('count')
            ->get();

        $totalOrders = Order::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])->count();
        $refundRate = $totalOrders > 0 ? ($summary['total_refunds'] / $totalOrders) * 100 : 0;

        $recentRefunds = Refund::with(['order:id,order_number', 'user:id,full_name'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.reports.refunds', compact(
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
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));
        $vendorId = $request->get('vendor_id');

        // Build base query helper function
        $buildBaseQuery = function () use ($dateFrom, $dateTo, $vendorId) {
            $query = Review::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            if ($vendorId) {
                $query->forVendor($vendorId);
            }
            return $query;
        };

        // Reviews over time
        $reviewsData = $buildBaseQuery()
            ->selectRaw("DATE(created_at) as date, COUNT(*) as count, AVG(product_rating) as avg_rating")
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Summary stats
        $summary = [
            'total_reviews' => $buildBaseQuery()->count(),
            'approved_reviews' => $buildBaseQuery()->approved()->count(),
            'pending_reviews' => $buildBaseQuery()->pending()->count(),
            'rejected_reviews' => $buildBaseQuery()->rejected()->count(),
            'average_rating' => $buildBaseQuery()->approved()->avg('product_rating') ?? 0,
            'verified_purchases' => $buildBaseQuery()->verifiedPurchase()->count(),
            'with_photos' => $buildBaseQuery()->whereHas('photos')->count(),
            'with_vendor_response' => $buildBaseQuery()->whereNotNull('vendor_response')->count(),
        ];

        // Rating distribution (approved reviews only)
        $ratingDistribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingDistribution[$i] = $buildBaseQuery()->approved()->where('product_rating', $i)->count();
        }
        $totalApproved = array_sum($ratingDistribution);
        $ratingPercentages = [];
        foreach ($ratingDistribution as $rating => $count) {
            $ratingPercentages[$rating] = $totalApproved > 0 ? round(($count / $totalApproved) * 100, 1) : 0;
        }

        // Reviews by status
        $reviewsByStatus = $buildBaseQuery()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Top reviewed products - use DB query then load products separately
        $topReviewedProductsData = Review::select('product_id')
            ->selectRaw('COUNT(*) as review_count, AVG(product_rating) as avg_rating')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->approved()
            ->when($vendorId, fn($q) => $q->forVendor($vendorId))
            ->groupBy('product_id')
            ->orderByDesc('review_count')
            ->limit(10)
            ->get();

        $topReviewedProductIds = $topReviewedProductsData->pluck('product_id')->toArray();
        $topReviewedProductsMap = Product::whereIn('id', $topReviewedProductIds)
            ->with('thumbnail')
            ->get()
            ->keyBy('id');

        $topReviewedProducts = $topReviewedProductsData->map(function ($item) use ($topReviewedProductsMap) {
            $item->product = $topReviewedProductsMap->get($item->product_id);
            return $item;
        });

        // Top rated products (min 3 reviews)
        $topRatedProductsData = Review::select('product_id')
            ->selectRaw('COUNT(*) as review_count, AVG(product_rating) as avg_rating')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->approved()
            ->when($vendorId, fn($q) => $q->forVendor($vendorId))
            ->groupBy('product_id')
            ->havingRaw('COUNT(*) >= 3')
            ->orderByDesc('avg_rating')
            ->limit(10)
            ->get();

        $topRatedProductIds = $topRatedProductsData->pluck('product_id')->toArray();
        $topRatedProductsMap = Product::whereIn('id', $topRatedProductIds)
            ->with('thumbnail')
            ->get()
            ->keyBy('id');

        $topRatedProducts = $topRatedProductsData->map(function ($item) use ($topRatedProductsMap) {
            $item->product = $topRatedProductsMap->get($item->product_id);
            return $item;
        });

        // Lowest rated products (min 3 reviews)
        $lowestRatedProductsData = Review::select('product_id')
            ->selectRaw('COUNT(*) as review_count, AVG(product_rating) as avg_rating')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->approved()
            ->when($vendorId, fn($q) => $q->forVendor($vendorId))
            ->groupBy('product_id')
            ->havingRaw('COUNT(*) >= 3')
            ->orderBy('avg_rating')
            ->limit(10)
            ->get();

        $lowestRatedProductIds = $lowestRatedProductsData->pluck('product_id')->toArray();
        $lowestRatedProductsMap = Product::whereIn('id', $lowestRatedProductIds)
            ->with('thumbnail')
            ->get()
            ->keyBy('id');

        $lowestRatedProducts = $lowestRatedProductsData->map(function ($item) use ($lowestRatedProductsMap) {
            $item->product = $lowestRatedProductsMap->get($item->product_id);
            return $item;
        });

        // Top reviewers
        $topReviewersData = Review::select('user_id')
            ->selectRaw('COUNT(*) as review_count, AVG(product_rating) as avg_rating')
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->orderByDesc('review_count')
            ->limit(10)
            ->get();

        $topReviewerIds = $topReviewersData->pluck('user_id')->toArray();
        $topReviewersMap = User::whereIn('id', $topReviewerIds)
            ->get(['id', 'full_name', 'email', 'phone'])
            ->keyBy('id');

        $topReviewers = $topReviewersData->map(function ($item) use ($topReviewersMap) {
            $item->user = $topReviewersMap->get($item->user_id);
            return $item;
        });

        // Reviews by vendor
        $reviewsByVendorData = DB::table('reviews')
            ->select('products.vendor_id')
            ->selectRaw('COUNT(reviews.id) as review_count, AVG(reviews.product_rating) as avg_rating')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->whereBetween('reviews.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->where('reviews.status', 'approved')
            ->whereNull('reviews.deleted_at')
            ->whereNull('products.deleted_at')
            ->groupBy('products.vendor_id')
            ->orderByDesc('review_count')
            ->limit(10)
            ->get();

        $vendorIds = $reviewsByVendorData->pluck('vendor_id')->toArray();
        $vendorsMap = Vendor::whereIn('id', $vendorIds)
            ->get(['id', 'business_name', 'logo'])
            ->keyBy('id');

        $reviewsByVendor = $reviewsByVendorData->map(function ($item) use ($vendorsMap) {
            $item->vendor = $vendorsMap->get($item->vendor_id);
            return $item;
        });

        // Recent reviews
        $recentReviews = Review::with(['user:id,full_name', 'product:id,name,slug'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($vendorId, fn($q) => $q->forVendor($vendorId))
            ->latest()
            ->limit(10)
            ->get();

        // Service & Delivery ratings
        $serviceRatings = [
            'avg_service' => $buildBaseQuery()->approved()->whereNotNull('service_rating')->avg('service_rating') ?? 0,
            'avg_delivery' => $buildBaseQuery()->approved()->whereNotNull('delivery_rating')->avg('delivery_rating') ?? 0,
        ];

        $vendors = Vendor::approved()->select('id', 'business_name')->orderBy('business_name')->get();

        // Previous period comparison
        $periodDays = Carbon::parse($dateFrom)->diffInDays(Carbon::parse($dateTo)) + 1;
        $previousFrom = Carbon::parse($dateFrom)->subDays($periodDays)->format('Y-m-d');
        $previousTo = Carbon::parse($dateFrom)->subDay()->format('Y-m-d');

        $previousQuery = Review::whereBetween('created_at', [$previousFrom . ' 00:00:00', $previousTo . ' 23:59:59']);
        if ($vendorId) {
            $previousQuery->forVendor($vendorId);
        }
        $previousReviewCount = $previousQuery->count();

        $reviewCountChange = $previousReviewCount > 0
            ? (($summary['total_reviews'] - $previousReviewCount) / $previousReviewCount) * 100
            : ($summary['total_reviews'] > 0 ? 100 : 0);

        return view('admin.reports.reviews', compact(
            'dateFrom',
            'dateTo',
            'vendorId',
            'reviewsData',
            'summary',
            'ratingDistribution',
            'ratingPercentages',
            'reviewsByStatus',
            'topReviewedProducts',
            'topRatedProducts',
            'lowestRatedProducts',
            'topReviewers',
            'reviewsByVendor',
            'recentReviews',
            'serviceRatings',
            'vendors',
            'reviewCountChange',
            'previousReviewCount'
        ));
    }

    public function wishlist(Request $request)
    {
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));
        $vendorId = $request->get('vendor_id');

        // Build base query
        $buildBaseQuery = function () use ($dateFrom, $dateTo, $vendorId) {
            $query = Wishlist::whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            if ($vendorId) {
                $query->whereHas('product', fn($q) => $q->where('vendor_id', $vendorId));
            }
            return $query;
        };

        // Wishlist trend over time
        $wishlistData = DB::table('wishlists')
            ->select(DB::raw("DATE(wishlists.created_at) as date"), DB::raw('COUNT(*) as count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($vendorId, fn($q) => $q->where('products.vendor_id', $vendorId))
            ->whereNull('products.deleted_at')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Summary stats
        $summary = [
            'total_wishlists' => $buildBaseQuery()->count(),
            'unique_products' => $buildBaseQuery()->distinct('product_id')->count('product_id'),
            'unique_users' => $buildBaseQuery()->distinct('user_id')->count('user_id'),
        ];

        // All-time stats
        $allTimeQuery = Wishlist::query();
        if ($vendorId) {
            $allTimeQuery->whereHas('product', fn($q) => $q->where('vendor_id', $vendorId));
        }
        $allTimeWishlists = $allTimeQuery->count();

        // Most wishlisted products
        $topWishlistedProductsData = DB::table('wishlists')
            ->select('wishlists.product_id', DB::raw('COUNT(*) as wishlist_count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($vendorId, fn($q) => $q->where('products.vendor_id', $vendorId))
            ->whereNull('products.deleted_at')
            ->groupBy('wishlists.product_id')
            ->orderByDesc('wishlist_count')
            ->limit(10)
            ->get();

        $topProductIds = $topWishlistedProductsData->pluck('product_id')->toArray();
        $topProductsMap = Product::whereIn('id', $topProductIds)
            ->with(['vendor:id,business_name', 'thumbnail'])
            ->get()
            ->keyBy('id');

        $topWishlistedProducts = $topWishlistedProductsData->map(function ($item) use ($topProductsMap) {
            $item->product = $topProductsMap->get($item->product_id);
            return $item;
        });

        // Wishlists by vendor
        $wishlistsByVendorData = DB::table('wishlists')
            ->select('products.vendor_id', DB::raw('COUNT(*) as wishlist_count'), DB::raw('COUNT(DISTINCT wishlists.product_id) as product_count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->whereNull('products.deleted_at')
            ->groupBy('products.vendor_id')
            ->orderByDesc('wishlist_count')
            ->limit(10)
            ->get();

        $vendorIds = $wishlistsByVendorData->pluck('vendor_id')->toArray();
        $vendorsMap = Vendor::whereIn('id', $vendorIds)
            ->get(['id', 'business_name', 'logo'])
            ->keyBy('id');

        $wishlistsByVendor = $wishlistsByVendorData->map(function ($item) use ($vendorsMap) {
            $item->vendor = $vendorsMap->get($item->vendor_id);
            return $item;
        });

        // Wishlists by category
        $wishlistsByCategory = DB::table('wishlists')
            ->select('products.category_id', 'categories.name as category_name', DB::raw('COUNT(*) as wishlist_count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($vendorId, fn($q) => $q->where('products.vendor_id', $vendorId))
            ->whereNull('products.deleted_at')
            ->groupBy('products.category_id', 'categories.name')
            ->orderByDesc('wishlist_count')
            ->limit(10)
            ->get();

        // High demand, low stock products
        $highDemandLowStockData = DB::table('wishlists')
            ->select('wishlists.product_id', DB::raw('COUNT(*) as wishlist_count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($vendorId, fn($q) => $q->where('products.vendor_id', $vendorId))
            ->whereRaw('products.quantity <= products.low_stock_threshold')
            ->whereNull('products.deleted_at')
            ->groupBy('wishlists.product_id')
            ->havingRaw('COUNT(*) >= 3')
            ->orderByDesc('wishlist_count')
            ->limit(10)
            ->get();

        $highDemandProductIds = $highDemandLowStockData->pluck('product_id')->toArray();
        $highDemandProductsMap = Product::whereIn('id', $highDemandProductIds)
            ->with(['vendor:id,business_name', 'thumbnail'])
            ->get()
            ->keyBy('id');

        $highDemandLowStock = $highDemandLowStockData->map(function ($item) use ($highDemandProductsMap) {
            $item->product = $highDemandProductsMap->get($item->product_id);
            return $item;
        });

        // Top users with wishlists
        $topUsersData = DB::table('wishlists')
            ->select('user_id', DB::raw('COUNT(*) as wishlist_count'))
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($vendorId, fn($q) => $q->where('products.vendor_id', $vendorId))
            ->whereNull('products.deleted_at')
            ->groupBy('user_id')
            ->orderByDesc('wishlist_count')
            ->limit(10)
            ->get();

        $userIds = $topUsersData->pluck('user_id')->toArray();
        $usersMap = User::whereIn('id', $userIds)
            ->get(['id', 'full_name', 'email', 'phone'])
            ->keyBy('id');

        $topUsers = $topUsersData->map(function ($item) use ($usersMap) {
            $item->user = $usersMap->get($item->user_id);
            return $item;
        });

        // Recent wishlist activity
        $recentWishlists = Wishlist::with(['product:id,name,slug,price,vendor_id', 'product.vendor:id,business_name', 'user:id,full_name,email'])
            ->whereBetween('wishlists.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($vendorId, fn($q) => $q->whereHas('product', fn($q2) => $q2->where('vendor_id', $vendorId)))
            ->latest()
            ->limit(15)
            ->get();

        // Previous period comparison
        $periodDays = Carbon::parse($dateFrom)->diffInDays(Carbon::parse($dateTo)) + 1;
        $previousFrom = Carbon::parse($dateFrom)->subDays($periodDays)->format('Y-m-d');
        $previousTo = Carbon::parse($dateFrom)->subDay()->format('Y-m-d');

        $previousQuery = Wishlist::whereBetween('created_at', [$previousFrom . ' 00:00:00', $previousTo . ' 23:59:59']);
        if ($vendorId) {
            $previousQuery->whereHas('product', fn($q) => $q->where('vendor_id', $vendorId));
        }
        $previousWishlists = $previousQuery->count();

        $wishlistChange = $previousWishlists > 0
            ? round((($summary['total_wishlists'] - $previousWishlists) / $previousWishlists) * 100, 1)
            : ($summary['total_wishlists'] > 0 ? 100 : 0);

        // Conversion rate (wishlists that resulted in orders)
        $wishlistedProductIds = $buildBaseQuery()->pluck('product_id')->unique()->toArray();
        $orderedFromWishlist = OrderItem::whereIn('product_id', $wishlistedProductIds)
            ->whereHas('order', fn($q) => $q->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                ->whereIn('payment_status', ['paid', 'partially_refunded']))
            ->distinct('product_id')
            ->count('product_id');

        $conversionRate = count($wishlistedProductIds) > 0
            ? round(($orderedFromWishlist / count($wishlistedProductIds)) * 100, 1)
            : 0;

        $vendors = Vendor::approved()->select('id', 'business_name')->orderBy('business_name')->get();

        return view('admin.reports.wishlist', compact(
            'dateFrom',
            'dateTo',
            'vendorId',
            'wishlistData',
            'summary',
            'allTimeWishlists',
            'topWishlistedProducts',
            'wishlistsByVendor',
            'wishlistsByCategory',
            'highDemandLowStock',
            'topUsers',
            'recentWishlists',
            'wishlistChange',
            'previousWishlists',
            'conversionRate',
            'vendors'
        ));
    }

    public function export(Request $request, $type)
    {
        $dateFrom = $request->get('from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));

        $filename = "{$type}_report_{$dateFrom}_to_{$dateTo}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($type, $dateFrom, $dateTo) {
            $file = fopen('php://output', 'w');

            switch ($type) {
                case 'sales':
                    fputcsv($file, ['Date', 'Total Orders', 'Paid Orders', 'Revenue (UZS)']);
                    Order::selectRaw("DATE(created_at) as date, COUNT(*) as orders, 
                            SUM(CASE WHEN payment_status IN ('paid', 'partially_refunded') THEN total_amount ELSE 0 END) as revenue,
                            SUM(CASE WHEN payment_status IN ('paid', 'partially_refunded') THEN 1 ELSE 0 END) as paid")
                        ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                        ->groupBy('date')
                        ->orderBy('date')
                        ->chunk(100, function ($rows) use ($file) {
                            foreach ($rows as $row) {
                                fputcsv($file, [$row->date, $row->orders, $row->paid, $row->revenue]);
                            }
                        });
                    break;

                case 'products':
                    fputcsv($file, ['Product', 'SKU', 'Vendor', 'Category', 'Price', 'Stock', 'Low Stock Threshold', 'Status', 'Expiry Date']);
                    Product::with(['vendor:id,business_name', 'category:id,name'])
                        ->chunk(100, function ($products) use ($file) {
                            foreach ($products as $product) {
                                fputcsv($file, [
                                    $product->name,
                                    $product->sku,
                                    $product->vendor?->business_name ?? 'N/A',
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
                    fputcsv($file, ['Order #', 'Date', 'Customer', 'Phone', 'Type', 'Subtotal', 'Discount', 'Delivery Fee', 'Total', 'Payment Method', 'Payment Status', 'Order Status']);
                    Order::with('user:id,full_name,phone')
                        ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                        ->chunk(100, function ($orders) use ($file) {
                            foreach ($orders as $order) {
                                fputcsv($file, [
                                    $order->order_number,
                                    $order->created_at->format('Y-m-d H:i'),
                                    $order->user?->full_name ?? $order->customer_name ?? 'Guest',
                                    $order->user?->phone ?? $order->customer_phone ?? 'N/A',
                                    $order->type,
                                    $order->subtotal,
                                    $order->discount_amount,
                                    $order->delivery_fee,
                                    $order->total_amount,
                                    $order->payment_method_code,
                                    $order->payment_status,
                                    $order->status
                                ]);
                            }
                        });
                    break;

                case 'vendors':
                    fputcsv($file, ['Business Name', 'Email', 'Phone', 'Status', 'Active Products', 'Total Orders', 'Total Revenue']);
                    Vendor::chunk(100, function ($vendors) use ($file) {
                        foreach ($vendors as $vendor) {
                            $orderCount = OrderVendorGroup::where('vendor_id', $vendor->id)->count();
                            $revenue = OrderVendorGroup::where('vendor_id', $vendor->id)
                                ->whereHas('order', fn($q) => $q->whereIn('payment_status', ['paid', 'partially_refunded']))
                                ->sum('subtotal');
                            $productCount = Product::where('vendor_id', $vendor->id)->where('status', 'active')->count();

                            fputcsv($file, [
                                $vendor->business_name,
                                $vendor->email,
                                $vendor->phone,
                                $vendor->status,
                                $productCount,
                                $orderCount,
                                $revenue
                            ]);
                        }
                    });
                    break;

                case 'refunds':
                    fputcsv($file, ['Refund #', 'Date', 'Order #', 'Customer', 'Amount', 'Reason', 'Status']);
                    Refund::with(['order:id,order_number', 'user:id,full_name'])
                        ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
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
                    fputcsv($file, ['ID', 'Date', 'Product', 'Reviewer', 'Email', 'Product Rating', 'Service Rating', 'Delivery Rating', 'Advantages', 'Disadvantages', 'Comment', 'Status', 'Verified Purchase', 'Has Photos', 'Vendor Response']);
                    Review::with(['product:id,name', 'user:id,full_name,email'])
                        ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                        ->chunk(100, function ($reviews) use ($file) {
                            foreach ($reviews as $review) {
                                fputcsv($file, [
                                    $review->id,
                                    $review->created_at->format('Y-m-d H:i'),
                                    $review->product?->name ?? 'N/A',
                                    $review->reviewer_name,
                                    $review->reviewer_email ?? 'N/A',
                                    $review->product_rating,
                                    $review->service_rating ?? 'N/A',
                                    $review->delivery_rating ?? 'N/A',
                                    $review->advantages ?? '',
                                    $review->disadvantages ?? '',
                                    $review->comment ?? '',
                                    $review->status,
                                    $review->is_verified_purchase ? 'Yes' : 'No',
                                    $review->hasPhotos() ? 'Yes' : 'No',
                                    $review->hasVendorResponse() ? 'Yes' : 'No'
                                ]);
                            }
                        });
                    break;
                case 'wishlist':
                    fputcsv($file, ['Date', 'Product', 'Product SKU', 'Vendor', 'Customer', 'Customer Email', 'Price']);
                    Wishlist::with(['product:id,name,sku,price,vendor_id', 'product.vendor:id,business_name', 'user:id,full_name,email'])
                        ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
                        ->orderBy('created_at', 'desc')
                        ->chunk(100, function ($wishlists) use ($file) {
                            foreach ($wishlists as $wishlist) {
                                fputcsv($file, [
                                    $wishlist->created_at->format('Y-m-d H:i'),
                                    $wishlist->product?->name ?? 'N/A',
                                    $wishlist->product?->sku ?? 'N/A',
                                    $wishlist->product?->vendor?->business_name ?? 'N/A',
                                    $wishlist->user?->full_name ?? 'N/A',
                                    $wishlist->user?->email ?? 'N/A',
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
