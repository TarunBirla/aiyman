@extends('admin.layouts.app')

@section('title', 'Top Sellers Report')
@section('page-title', 'Top Sellers Report')

@section('content')

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $dateFrom }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $dateTo }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Show Top</label>
                <select name="limit"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    <option value="10" {{ $limit == 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ $limit == 20 ? 'selected' : '' }}>20</option>
                    <option value="50" {{ $limit == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ $limit == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>
            <button type="submit"
                class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors">
                <i class="fas fa-filter mr-2"></i> Apply
            </button>
        </form>
    </div>

    {{-- Top Products --}}
    <div class="bg-white rounded-xl shadow-sm mb-6">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-trophy text-yellow-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Top Selling Products</h3>
                    <p class="text-sm text-gray-500">Ranked by revenue</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Rank
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Product
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Qty
                            Sold</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Orders
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topProducts as $index => $product)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                @if ($index < 3)
                                    <span
                                        class="w-8 h-8 rounded-full inline-flex items-center justify-center font-bold text-sm
                                        {{ $index == 0 ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $index == 1 ? 'bg-gray-200 text-gray-700' : '' }}
                                        {{ $index == 2 ? 'bg-orange-100 text-orange-700' : '' }}">
                                        {{ $index + 1 }}
                                    </span>
                                @else
                                    <span class="text-gray-500 ml-2">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $product->product_name }}</p>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-600">{{ number_format($product->total_quantity) }}
                            </td>
                            <td class="px-6 py-4 text-right text-gray-600">{{ number_format($product->order_count) }}</td>
                            <td class="px-6 py-4 text-right">
                                <span
                                    class="font-semibold text-emerald-600">{{ number_format($product->total_revenue) }}</span>
                                <span class="text-xs text-gray-400">UZS</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-box-open text-4xl text-gray-300 mb-3"></i>
                                <p>No sales data found for this period</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top Vendors & Categories --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Top Vendors --}}
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-store text-purple-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Top Vendors</h3>
                        <p class="text-sm text-gray-500">By revenue generated</p>
                    </div>
                </div>
            </div>
            <div class="p-6 space-y-3">
                @forelse($topVendors as $index => $vendor)
                    <div
                        class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                        <div class="flex items-center">
                            <span
                                class="w-8 h-8 rounded-full flex items-center justify-center font-semibold text-sm mr-3
                                {{ $index < 3 ? 'bg-purple-100 text-purple-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <p class="font-medium text-gray-800">
                                    {{ $vendor->vendor?->business_name ?? 'Unknown Vendor' }}</p>
                                <p class="text-xs text-gray-500">{{ number_format($vendor->order_count) }} orders</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-emerald-600">{{ number_format($vendor->total_revenue) }}</p>
                            <p class="text-xs text-gray-400">UZS</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-store-slash text-3xl text-gray-300 mb-2"></i>
                        <p>No vendor data found</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Top Categories --}}
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-tags text-blue-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Top Categories</h3>
                        <p class="text-sm text-gray-500">By revenue generated</p>
                    </div>
                </div>
            </div>
            <div class="p-6 space-y-3">
                @forelse($topCategories as $index => $category)
                    <div
                        class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                        <div class="flex items-center">
                            <span
                                class="w-8 h-8 rounded-full flex items-center justify-center font-semibold text-sm mr-3
                                {{ $index < 3 ? 'bg-blue-100 text-blue-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <p class="font-medium text-gray-800">{{ $category->category_name }}</p>
                                <p class="text-xs text-gray-500">{{ number_format($category->total_quantity) }} items sold
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-emerald-600">{{ number_format($category->total_revenue) }}</p>
                            <p class="text-xs text-gray-400">UZS</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-folder-open text-3xl text-gray-300 mb-2"></i>
                        <p>No category data found</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Top Customers --}}
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-users text-indigo-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Top Customers</h3>
                    <p class="text-sm text-gray-500">By total spending</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Rank
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Contact</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Orders</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total
                            Spent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topCustomers as $index => $customer)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                @if ($index < 3)
                                    <span
                                        class="w-8 h-8 rounded-full inline-flex items-center justify-center font-bold text-sm
                                        {{ $index == 0 ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $index == 1 ? 'bg-gray-200 text-gray-700' : '' }}
                                        {{ $index == 2 ? 'bg-orange-100 text-orange-700' : '' }}">
                                        {{ $index + 1 }}
                                    </span>
                                @else
                                    <span class="text-gray-500 ml-2">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $customer->user?->full_name ?? 'Unknown' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-600">{{ $customer->user?->phone ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400">{{ $customer->user?->email ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-600">{{ number_format($customer->order_count) }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span
                                    class="font-semibold text-emerald-600">{{ number_format($customer->total_spent) }}</span>
                                <span class="text-xs text-gray-400">UZS</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-users-slash text-4xl text-gray-300 mb-3"></i>
                                <p>No customer data found for this period</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
