@extends('vendor.layouts.app')

@section('title', 'Delivery Time Slots')
@section('page-title', 'Delivery Time Slots')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-emerald-100 rounded-lg">
                    <i class="fas fa-clock text-emerald-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Total Slots</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Active</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['active'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-gray-100 rounded-lg">
                    <i class="fas fa-pause-circle text-gray-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Inactive</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['inactive'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-calendar-week text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Days Covered</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['days_covered'] }}/7</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Manage Delivery Time Slots</h2>
                <p class="text-sm text-gray-500">Define when customers can schedule deliveries from your store.</p>
            </div>
            <div class="flex gap-2">
                <button onclick="openCopyModal()"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-copy mr-2"></i> Copy Slots
                </button>
                <a href="{{ route('vendor.delivery-slots.create') }}"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-plus mr-2"></i> Add Slot
                </a>
            </div>
        </div>
    </div>

    {{-- Bulk Errors --}}
    @if (session('bulk_errors'))
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
            <div class="flex">
                <i class="fas fa-exclamation-triangle text-yellow-600 mt-0.5"></i>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Some slots were skipped:</h3>
                    <ul class="mt-2 text-sm text-yellow-700 list-disc list-inside">
                        @foreach (session('bulk_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Time Slots by Day --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach ($slotsByDay as $dayNum => $dayData)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">{{ $dayData['day'] }}</h3>
                    <span
                        class="text-xs px-2 py-1 rounded-full {{ $dayData['slots']->where('is_active', true)->count() > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ $dayData['slots']->where('is_active', true)->count() }} active
                    </span>
                </div>
                <div class="p-4">
                    @if ($dayData['slots']->isEmpty())
                        <div class="text-center py-6">
                            <i class="fas fa-clock text-gray-300 text-3xl mb-2"></i>
                            <p class="text-gray-400 text-sm">No delivery slots</p>
                            <a href="{{ route('vendor.delivery-slots.create') }}?day={{ $dayNum }}"
                                class="text-emerald-600 text-sm hover:underline mt-2 inline-block">
                                Add slot
                            </a>
                        </div>
                    @else
                        <div class="space-y-2">
                            @foreach ($dayData['slots'] as $slot)
                                <div
                                    class="flex items-center justify-between p-3 rounded-lg {{ $slot->is_active ? 'bg-emerald-50' : 'bg-gray-50' }}">
                                    <div class="flex items-center">
                                        <div
                                            class="w-2 h-2 rounded-full {{ $slot->is_active ? 'bg-emerald-500' : 'bg-gray-400' }} mr-3">
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $slot->time_range }}</p>
                                            @if ($slot->max_orders)
                                                <p class="text-xs text-gray-500">Max {{ $slot->max_orders }} orders</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <form action="{{ route('vendor.delivery-slots.toggle-status', $slot) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="p-2 text-gray-400 hover:text-yellow-600 transition"
                                                title="{{ $slot->is_active ? 'Deactivate' : 'Activate' }}">
                                                <i class="fas {{ $slot->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('vendor.delivery-slots.edit', $slot) }}"
                                            class="p-2 text-gray-400 hover:text-blue-600 transition" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('vendor.delivery-slots.destroy', $slot) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Delete this time slot?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition"
                                                title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Copy Slots Modal --}}
    <div id="copyModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black opacity-50" onclick="closeCopyModal()"></div>
            <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Copy Time Slots</h3>
                <form action="{{ route('vendor.delivery-slots.copy-from-day') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Copy from</label>
                        <select name="from_day"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            @foreach (\App\Models\VendorDeliveryTimeSlot::DAYS as $num => $name)
                                <option value="{{ $num }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Copy to</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach (\App\Models\VendorDeliveryTimeSlot::DAYS as $num => $name)
                                <label class="flex items-center">
                                    <input type="checkbox" name="to_days[]" value="{{ $num }}"
                                        class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                    <span class="ml-2 text-sm text-gray-700">{{ $name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeCopyModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                            Copy Slots
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openCopyModal() {
            document.getElementById('copyModal').classList.remove('hidden');
        }

        function closeCopyModal() {
            document.getElementById('copyModal').classList.add('hidden');
        }
    </script>

@endsection
