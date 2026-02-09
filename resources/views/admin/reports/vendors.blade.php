@extends('admin.layouts.app')

@section('title', 'Vendor Performance Report')
@section('page-title', 'Vendor Performance Report')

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
            <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                <i class="fas fa-filter mr-2"></i> Apply
            </button>
            <a href="{{ route('admin.reports.export', ['type' => 'vendors', 'from' => $dateFrom, 'to' => $dateTo]) }}"
                class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-download mr-2"></i> Export
            </a>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Total Vendors</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_vendors']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Approved</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ number_format($summary['approved_vendors']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Pending Approval</p>
            <p class="text-2xl font-bold text-yellow-600 mt-1">{{ number_format($summary['pending_vendors']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Period Revenue</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">{{ number_format($summary['total_revenue']) }}</p>
            <p class="text-xs text-gray-400">UZS</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">New This Period</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ number_format($newVendors) }}</p>
        </div>
    </div>

    {{-- Vendor Performance Table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Vendor Performance</h3>
            <p class="text-sm text-gray-500">Ranked by revenue for selected period</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Rank</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Vendor</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Active Products</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Low Stock</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Orders</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Revenue</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($vendorPerformance as $index => $vendor)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                @if ($index < 3 && $vendor->total_revenue > 0)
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
                                <div class="flex items-center">
                                    @if ($vendor->logo)
                                        <img src="{{ Storage::url($vendor->logo) }}" alt=""
                                            class="w-10 h-10 rounded-lg object-cover mr-3">
                                    @else
                                        <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-store text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $vendor->business_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $vendor->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-gray-800 font-medium">{{ $vendor->products_count }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if ($vendor->low_stock_count > 0)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                        {{ $vendor->low_stock_count }}
                                    </span>
                                @else
                                    <span class="text-gray-400">0</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-gray-600">{{ number_format($vendor->total_orders) }}</td>
                            <td class="px-6 py-4 text-right">
                                <span
                                    class="font-semibold text-emerald-600">{{ number_format($vendor->total_revenue) }}</span>
                                <span class="text-xs text-gray-400">UZS</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.vendors.show', $vendor) }}"
                                    class="text-emerald-600 hover:text-emerald-800 transition">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-store-slash text-4xl text-gray-300 mb-3"></i>
                                <p>No approved vendors found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
