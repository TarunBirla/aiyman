@extends('vendor.layouts.app')

@section('title', 'Add Delivery Time Slot')
@section('page-title', 'Add Delivery Time Slot')

@section('content')

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Create New Time Slot</h2>
                <p class="text-sm text-gray-500">Define a delivery time window for a specific day.</p>
            </div>

            <form action="{{ route('vendor.delivery-slots.store') }}" method="POST" class="p-6">
                @csrf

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
                                    {{ old('day_of_week', request('day')) == $num ? 'selected' : '' }}>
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
                            <input type="time" name="start_time" id="start_time" required value="{{ old('start_time') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('start_time') border-red-500 @enderror">
                            @error('start_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">
                                End Time <span class="text-red-500">*</span>
                            </label>
                            <input type="time" name="end_time" id="end_time" required value="{{ old('end_time') }}"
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
                            value="{{ old('max_orders') }}" placeholder="Leave empty for unlimited"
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
                            {{ old('is_active', true) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Active (available for customers)</label>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end space-x-3">
                    <a href="{{ route('vendor.delivery-slots.index') }}"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        Create Time Slot
                    </button>
                </div>
            </form>
        </div>

        {{-- Quick Add Multiple --}}
        <div class="mt-6 bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Quick Add Multiple Slots</h3>
                <p class="text-sm text-gray-500">Add multiple time slots at once for a day.</p>
            </div>
            <form action="{{ route('vendor.delivery-slots.bulk-store') }}" method="POST" class="p-6">
                @csrf
                <div id="bulk-slots">
                    <div class="slot-row flex items-center gap-3 mb-3">
                        <select name="slots[0][day_of_week]" required
                            class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                            @foreach ($days as $num => $name)
                                <option value="{{ $num }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        <input type="time" name="slots[0][start_time]" required
                            class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                        <span class="text-gray-500">to</span>
                        <input type="time" name="slots[0][end_time]" required
                            class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                        <input type="number" name="slots[0][max_orders]" placeholder="Max orders" min="1"
                            class="w-28 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                        <button type="button" onclick="removeSlotRow(this)" class="text-red-500 hover:text-red-700 hidden">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <button type="button" onclick="addSlotRow()" class="text-emerald-600 hover:text-emerald-700 text-sm mb-4">
                    <i class="fas fa-plus mr-1"></i> Add another slot
                </button>
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        Create All Slots
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let slotIndex = 1;

        function addSlotRow() {
            const container = document.getElementById('bulk-slots');
            const days = @json($days);

            let dayOptions = '';
            for (const [num, name] of Object.entries(days)) {
                dayOptions += `<option value="${num}">${name}</option>`;
            }

            const row = document.createElement('div');
            row.className = 'slot-row flex items-center gap-3 mb-3';
            row.innerHTML = `
                <select name="slots[${slotIndex}][day_of_week]" required class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                    ${dayOptions}
                </select>
                <input type="time" name="slots[${slotIndex}][start_time]" required class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                <span class="text-gray-500">to</span>
                <input type="time" name="slots[${slotIndex}][end_time]" required class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                <input type="number" name="slots[${slotIndex}][max_orders]" placeholder="Max orders" min="1" class="w-28 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                <button type="button" onclick="removeSlotRow(this)" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(row);
            slotIndex++;
        }

        function removeSlotRow(btn) {
            btn.closest('.slot-row').remove();
        }
    </script>

@endsection
