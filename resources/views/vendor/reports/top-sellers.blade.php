@extends('vendor.layouts.app')

@section('title', 'Top Sellers')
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
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                <i class="fas fa-filter mr-2"></i> Apply
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Top Products --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-box text-emerald-600 mr-2"></i> Top Products
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Qty Sold</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($topProducts as $index => $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-800">{{ Str::limit($product->product_name, 40) }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->order_count }} orders</p>
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-gray-800">
                                    {{ number_format($product->total_quantity) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <p class="font-semibold text-emerald-600">{{ number_format($product->total_revenue) }}
                                    </p>
                                    <p class="text-xs text-gray-400">UZS</p>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-box-open text-4xl text-gray-300 mb-3"></i>
                                    <p>No sales data available</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top Categories --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-tags text-blue-600 mr-2"></i> Top Categories
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Qty Sold</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($topCategories as $index => $category)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $category->category_name }}</td>
                                <td class="px-6 py-4 text-right font-medium text-gray-800">
                                    {{ number_format($category->total_quantity) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <p class="font-semibold text-blue-600">{{ number_format($category->total_revenue) }}
                                    </p>
                                    <p class="text-xs text-gray-400">UZS</p>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-tags text-4xl text-gray-300 mb-3"></i>
                                    <p>No category data available</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
