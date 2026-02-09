@extends('vendor.layouts.app')

@section('title', 'Edit Delivery Time Slot')
@section('page-title', 'Edit Delivery Time Slot')

@section('content')

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Edit Time Slot</h2>
                <p class="text-sm text-gray-500">{{ $deliverySlot->display_label }}</p>
            </div>

            <form action="{{ route('vendor.delivery-slots.update', $deliverySlot) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    {{-- Day of Week --}}
                    <div>
                        <label for="day_of_week" class="block text-sm font-medium text-gray-700 mb-2">
                            Day of Week <span class="text-red-500">*</span>
                        </label>
                        <select name="day_of_week" id="day_of_week" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('day_of_week') border-red-500 @enderror">
                            @foreach ($days as $num => $name)
                                <option value="{{ $num }}"
                                    {{ old('day_of_week', $deliverySlot->day_of_week) == $num ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error('day_of_week')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Time Range --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">
                                Start Time <span class="text-red-500">*</span>
                            </label>
                            <input type="time" name="start_time" id="start_time" required
                                value="{{ old('start_time', \Carbon\Carbon::parse($deliverySlot->start_time)->format('H:i')) }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('start_time') border-red-500 @enderror">
                            @error('start_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">
                                End Time <span class="text-red-500">*</span>
                            </label>
                            <input type="time" name="end_time" id="end_time" required
                                value="{{ old('end_time', \Carbon\Carbon::parse($deliverySlot->end_time)->format('H:i')) }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('end_time') border-red-500 @enderror">
                            @error('end_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @error('time')
                        <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        </div>
                    @enderror

                    {{-- Max Orders --}}
                    <div>
                        <label for="max_orders" class="block text-sm font-medium text-gray-700 mb-2">
                            Maximum Orders per Slot
                        </label>
                        <input type="number" name="max_orders" id="max_orders" min="1"
                            value="{{ old('max_orders', $deliverySlot->max_orders) }}"
                            placeholder="Leave empty for unlimited"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('max_orders') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-gray-500">Limit how many orders can be placed for this time slot.</p>
                        @error('max_orders')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Active Status --}}
                    <div class="flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', $deliverySlot->is_active) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Active (available for customers)</label>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between">
                    <form action="{{ route('vendor.delivery-slots.destroy', $deliverySlot) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this time slot?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm">
                            <i class="fas fa-trash mr-1"></i> Delete Slot
                        </button>
                    </form>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('vendor.delivery-slots.index') }}"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            Update Time Slot
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
