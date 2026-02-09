@extends('admin.layouts.app')

@section('title', 'Inventory Report')
@section('page-title', 'Inventory Report')

@section('content')

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Total Products</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_products']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Inventory Value</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">{{ number_format($summary['total_value']) }}</p>
            <p class="text-xs text-gray-400">UZS</p>
        </div>
        <a href="{{ route('admin.reports.inventory', ['filter' => 'low_stock']) }}"
            class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition {{ $summary['low_stock'] > 0 ? 'border-l-4 border-yellow-500' : '' }}">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Low Stock</p>
            <p class="text-2xl font-bold {{ $summary['low_stock'] > 0 ? 'text-yellow-600' : 'text-gray-800' }} mt-1">
                {{ $summary['low_stock'] }}</p>
        </a>
        <a href="{{ route('admin.reports.inventory', ['filter' => 'out_of_stock']) }}"
            class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition {{ $summary['out_of_stock'] > 0 ? 'border-l-4 border-red-500' : '' }}">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Out of Stock</p>
            <p class="text-2xl font-bold {{ $summary['out_of_stock'] > 0 ? 'text-red-600' : 'text-gray-800' }} mt-1">
                {{ $summary['out_of_stock'] }}</p>
        </a>
        <a href="{{ route('admin.reports.inventory', ['filter' => 'expiring']) }}"
            class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition {{ $summary['expiring_soon'] > 0 ? 'border-l-4 border-orange-500' : '' }}">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Expiring Soon</p>
            <p class="text-2xl font-bold {{ $summary['expiring_soon'] > 0 ? 'text-orange-600' : 'text-gray-800' }} mt-1">
                {{ $summary['expiring_soon'] }}</p>
        </a>
        <a href="{{ route('admin.reports.inventory', ['filter' => 'expired']) }}"
            class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition {{ $summary['expired'] > 0 ? 'border-l-4 border-red-600' : '' }}">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Expired</p>
            <p class="text-2xl font-bold {{ $summary['expired'] > 0 ? 'text-red-600' : 'text-gray-800' }} mt-1">
                {{ $summary['expired'] }}</p>
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter</label>
                <select name="filter"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>All Products</option>
                    <option value="low_stock" {{ $filter === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                    <option value="out_of_stock" {{ $filter === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    <option value="expiring" {{ $filter === 'expiring' ? 'selected' : '' }}>Expiring Soon (30 days)
                    </option>
                    <option value="expired" {{ $filter === 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Vendor</label>
                <select name="vendor_id"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    <option value="">All Vendors</option>
                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ $vendorId == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->business_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category_id"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                <i class="fas fa-filter mr-2"></i> Apply
            </button>
            @if ($filter !== 'all' || $vendorId || $categoryId)
                <a href="{{ route('admin.reports.inventory') }}"
                    class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-2"></i> Clear
                </a>
            @endif
            <a href="{{ route('admin.reports.export', 'products') }}"
                class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-download mr-2"></i> Export
            </a>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Products Table --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">
                    Products
                    <span class="text-sm font-normal text-gray-500">({{ $products->total() }} results)</span>
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Vendor</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Stock</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Expiry</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($products as $product)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">{{ Str::limit($product->name, 35) }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->sku }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $product->vendor?->business_name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm">{{ number_format($product->price) }}</td>
                                <td class="px-6 py-4 text-right">
                                    @if ($product->quantity <= 0)
                                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Out
                                            of Stock</span>
                                    @elseif($product->quantity <= $product->low_stock_threshold)
                                        <span
                                            class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">{{ $product->quantity }}
                                            left</span>
                                    @else
                                        <span class="text-gray-800 font-medium">{{ $product->quantity }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if ($product->expiry_date)
                                        @if ($product->expiry_date->isPast())
                                            <span
                                                class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Expired</span>
                                        @elseif($product->expiry_date->diffInDays(now()) <= 30)
                                            <span
                                                class="px-2 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-medium">
                                                {{ $product->expiry_date->format('M d') }}
                                            </span>
                                        @else
                                            <span
                                                class="text-gray-600 text-sm">{{ $product->expiry_date->format('M d, Y') }}</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-box-open text-4xl text-gray-300 mb-3"></i>
                                    <p>No products found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($products->hasPages())
                <div class="p-6 border-t border-gray-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

        {{-- Sidebar Stats --}}
        <div class="space-y-6">
            {{-- Stock by Category --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Stock by Category</h3>
                <div class="space-y-3">
                    @forelse($stockByCategory as $cat)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700">{{ $cat->category?->name ?? 'Uncategorized' }}</span>
                            <div class="text-right">
                                <p class="font-semibold text-gray-800">{{ number_format($cat->total_quantity) }}</p>
                                <p class="text-xs text-gray-400">{{ number_format($cat->total_value) }} UZS</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No data available</p>
                    @endforelse
                </div>
            </div>

            {{-- Stock by Vendor --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Vendors by Stock Value</h3>
                <div class="space-y-3">
                    @forelse($stockByVendor as $v)
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="font-medium text-gray-800">{{ $v->vendor?->business_name ?? 'Unknown' }}</p>
                            <div class="flex justify-between text-sm text-gray-600 mt-1">
                                <span>{{ $v->product_count }} products</span>
                                <span>{{ number_format($v->total_value) }} UZS</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No data available</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

@endsection
