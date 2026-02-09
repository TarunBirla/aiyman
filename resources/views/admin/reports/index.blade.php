@extends('admin.layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports Dashboard')

@section('content')

    {{-- Quick Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-7 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Today's Revenue</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">{{ number_format($quickStats['today_revenue']) }}</p>
            <p class="text-xs text-gray-400">UZS</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Today's Orders</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ number_format($quickStats['today_orders']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Monthly Revenue</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">{{ number_format($quickStats['month_revenue']) }}</p>
            <p class="text-xs text-gray-400">UZS</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Monthly Orders</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ number_format($quickStats['month_orders']) }}</p>
        </div>
        <div
            class="bg-white rounded-xl shadow-sm p-4 {{ $quickStats['low_stock_count'] > 0 ? 'border-l-4 border-yellow-500' : '' }}">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Low Stock Items</p>
            <p class="text-xl font-bold text-yellow-600 mt-1">{{ $quickStats['low_stock_count'] }}</p>
        </div>
        <div
            class="bg-white rounded-xl shadow-sm p-4 {{ $quickStats['pending_refunds'] > 0 ? 'border-l-4 border-red-500' : '' }}">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Pending Refunds</p>
            <p class="text-xl font-bold text-red-600 mt-1">{{ $quickStats['pending_refunds'] }}</p>
        </div>
        <div
            class="bg-white rounded-xl shadow-sm p-4 {{ $quickStats['pending_reviews'] > 0 ? 'border-l-4 border-yellow-500' : '' }}">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Pending Reviews</p>
            <p class="text-xl font-bold text-yellow-600 mt-1">{{ $quickStats['pending_reviews'] }}</p>
        </div>
    </div>

    {{-- Report Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

        {{-- Sales Report --}}
        <a href="{{ route('admin.reports.sales') }}"
            class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition-shadow group border border-transparent hover:border-emerald-200">
            <div class="flex items-start justify-between">
                <div
                    class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                    <i class="fas fa-chart-line text-emerald-600 text-2xl"></i>
                </div>
                <i class="fas fa-arrow-right text-gray-300 group-hover:text-emerald-500 transition-colors"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mt-4">Sales Report</h3>
            <p class="text-sm text-gray-500 mt-1">Revenue trends, order analytics, payment methods breakdown</p>
        </a>

        {{-- Top Sellers --}}
        <a href="{{ route('admin.reports.top-sellers') }}"
            class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition-shadow group border border-transparent hover:border-blue-200">
            <div class="flex items-start justify-between">
                <div
                    class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                    <i class="fas fa-trophy text-blue-600 text-2xl"></i>
                </div>
                <i class="fas fa-arrow-right text-gray-300 group-hover:text-blue-500 transition-colors"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mt-4">Top Sellers</h3>
            <p class="text-sm text-gray-500 mt-1">Best products, vendors, categories, and customers</p>
        </a>

        {{-- Inventory Report --}}
        <a href="{{ route('admin.reports.inventory') }}"
            class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition-shadow group border border-transparent hover:border-orange-200">
            <div class="flex items-start justify-between">
                <div
                    class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center group-hover:bg-orange-200 transition-colors">
                    <i class="fas fa-boxes text-orange-600 text-2xl"></i>
                </div>
                <i class="fas fa-arrow-right text-gray-300 group-hover:text-orange-500 transition-colors"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mt-4">Inventory Report</h3>
            <p class="text-sm text-gray-500 mt-1">Stock levels, low stock alerts, expiring products</p>
        </a>

        {{-- Vendor Performance --}}
        <a href="{{ route('admin.reports.vendors') }}"
            class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition-shadow group border border-transparent hover:border-purple-200">
            <div class="flex items-start justify-between">
                <div
                    class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                    <i class="fas fa-store text-purple-600 text-2xl"></i>
                </div>
                <i class="fas fa-arrow-right text-gray-300 group-hover:text-purple-500 transition-colors"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mt-4">Vendor Performance</h3>
            <p class="text-sm text-gray-500 mt-1">Vendor sales, order fulfillment, revenue by store</p>
        </a>

        {{-- Refunds Report --}}
        <a href="{{ route('admin.reports.refunds') }}"
            class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition-shadow group border border-transparent hover:border-red-200">
            <div class="flex items-start justify-between">
                <div
                    class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center group-hover:bg-red-200 transition-colors">
                    <i class="fas fa-undo text-red-600 text-2xl"></i>
                </div>
                <i class="fas fa-arrow-right text-gray-300 group-hover:text-red-500 transition-colors"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mt-4">Refunds Report</h3>
            <p class="text-sm text-gray-500 mt-1">Refund trends, reasons, rates, and problematic items</p>
        </a>

        {{-- Reviews Report --}}
        <a href="{{ route('admin.reports.reviews') }}"
            class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition-shadow group border border-transparent hover:border-yellow-200">
            <div class="flex items-start justify-between">
                <div
                    class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center group-hover:bg-yellow-200 transition-colors">
                    <i class="fas fa-star text-yellow-600 text-2xl"></i>
                </div>
                <i class="fas fa-arrow-right text-gray-300 group-hover:text-yellow-500 transition-colors"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mt-4">Reviews Report</h3>
            <p class="text-sm text-gray-500 mt-1">Rating analytics, top reviewed products, customer feedback</p>
        </a>

        {{-- Wishlist Report --}}
        <a href="{{ route('admin.reports.wishlist') }}"
            class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition-shadow group border border-transparent hover:border-pink-200">
            <div class="flex items-start justify-between">
                <div
                    class="w-14 h-14 bg-pink-100 rounded-xl flex items-center justify-center group-hover:bg-pink-200 transition-colors">
                    <i class="fas fa-heart text-pink-600 text-2xl"></i>
                </div>
                <i class="fas fa-arrow-right text-gray-300 group-hover:text-pink-500 transition-colors"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mt-4">Wishlist Report</h3>
            <p class="text-sm text-gray-500 mt-1">Customer interest, vendor comparison, demand analytics</p>
        </a>

        {{-- Export Data --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-start justify-between">
                <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-download text-gray-600 text-2xl"></i>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mt-4">Export Data</h3>
            <p class="text-sm text-gray-500 mt-1 mb-4">Download reports as CSV files</p>

            <div class="space-y-2">
                <a href="{{ route('admin.reports.export', 'sales') }}"
                    class="flex items-center px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 text-sm transition-colors">
                    <i class="fas fa-file-csv text-green-600 mr-2"></i>
                    <span>Sales Data</span>
                </a>
                <a href="{{ route('admin.reports.export', 'orders') }}"
                    class="flex items-center px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 text-sm transition-colors">
                    <i class="fas fa-file-csv text-green-600 mr-2"></i>
                    <span>Orders</span>
                </a>
                <a href="{{ route('admin.reports.export', 'products') }}"
                    class="flex items-center px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 text-sm transition-colors">
                    <i class="fas fa-file-csv text-green-600 mr-2"></i>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.reports.export', 'vendors') }}"
                    class="flex items-center px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 text-sm transition-colors">
                    <i class="fas fa-file-csv text-green-600 mr-2"></i>
                    <span>Vendors</span>
                </a>
                <a href="{{ route('admin.reports.export', 'reviews') }}"
                    class="flex items-center px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 text-sm transition-colors">
                    <i class="fas fa-file-csv text-green-600 mr-2"></i>
                    <span>Reviews</span>
                </a>
                <a href="{{ route('admin.reports.export', 'wishlist') }}"
                    class="flex items-center px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 text-sm transition-colors">
                    <i class="fas fa-file-csv text-green-600 mr-2"></i>
                    <span>Wishlist</span>
                </a>
                <a href="{{ route('admin.reports.export', 'refunds') }}"
                    class="flex items-center px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 text-sm transition-colors">
                    <i class="fas fa-file-csv text-green-600 mr-2"></i>
                    <span>Refunds</span>
                </a>
            </div>
        </div>
    </div>

@endsection
