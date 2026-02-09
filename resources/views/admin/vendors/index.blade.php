@extends('admin.layouts.app')

@section('title', 'Vendors')
@section('page-title', 'Vendors Management')

@section('content')

    {{-- Header Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <p class="text-gray-600">Manage all vendor applications and accounts</p>
        </div>
        <a href="{{ route('admin.vendors.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
            <i class="fas fa-plus mr-2"></i> Add Vendor
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filters Card --}}
    <div class="bg-white rounded-xl shadow-sm mb-6">
        
        {{-- Status Tabs --}}
        <div class="border-b px-6 pt-4">
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('admin.vendors.index') }}" 
                   class="pb-3 px-1 border-b-2 transition {{ !request('status') || request('status') === 'all' ? 'border-emerald-600 text-emerald-600 font-medium' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    All <span class="ml-1 text-xs bg-gray-100 px-2 py-0.5 rounded-full">{{ $counts['all'] }}</span>
                </a>
                <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}" 
                   class="pb-3 px-1 border-b-2 transition {{ request('status') === 'pending' ? 'border-yellow-500 text-yellow-600 font-medium' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    Pending <span class="ml-1 text-xs bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full">{{ $counts['pending'] }}</span>
                </a>
                <a href="{{ route('admin.vendors.index', ['status' => 'approved']) }}" 
                   class="pb-3 px-1 border-b-2 transition {{ request('status') === 'approved' ? 'border-green-500 text-green-600 font-medium' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    Approved <span class="ml-1 text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded-full">{{ $counts['approved'] }}</span>
                </a>
                <a href="{{ route('admin.vendors.index', ['status' => 'rejected']) }}" 
                   class="pb-3 px-1 border-b-2 transition {{ request('status') === 'rejected' ? 'border-red-500 text-red-600 font-medium' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    Rejected <span class="ml-1 text-xs bg-red-100 text-red-800 px-2 py-0.5 rounded-full">{{ $counts['rejected'] }}</span>
                </a>
            </div>
        </div>

        {{-- Search --}}
        <div class="p-4">
            <form method="GET" action="{{ route('admin.vendors.index') }}" class="flex gap-4">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search by business name, email, or city..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition">
                    <i class="fas fa-search mr-2"></i> Search
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.vendors.index', ['status' => request('status')]) }}" 
                       class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Clear
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- Vendors Table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Vendor</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Contact</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Location</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Commission</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Registered</th>
                    <th class="text-right px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($vendors as $vendor)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->business_name }}" 
                                     class="w-10 h-10 rounded-lg object-cover">
                                <div class="ml-3">
                                    <p class="font-medium text-gray-900">{{ $vendor->business_name }}</p>
                                    <p class="text-sm text-gray-500">{{ Str::limit($vendor->description, 30) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">{{ $vendor->email }}</p>
                            <p class="text-sm text-gray-500">{{ $vendor->phone }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">{{ $vendor->city }}</p>
                            <p class="text-sm text-gray-500">{{ $vendor->province }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-medium text-gray-900">{{ $vendor->commission_rate }}%</span>
                        </td>
                        <td class="px-6 py-4">
                            {!! $vendor->status_badge !!}
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-500">{{ $vendor->created_at->format('M d, Y') }}</p>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.vendors.show', $vendor) }}" 
                                   class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.vendors.edit', $vendor) }}" 
                                   class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.vendors.destroy', $vendor) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this vendor?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-store text-gray-300 text-5xl mb-4"></i>
                                <p class="text-gray-500 text-lg">No vendors found</p>
                                <a href="{{ route('admin.vendors.create') }}" class="mt-4 text-emerald-600 hover:underline">
                                    Add your first vendor
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($vendors->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $vendors->links() }}
            </div>
        @endif
    </div>

@endsection