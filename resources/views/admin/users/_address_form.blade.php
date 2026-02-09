@php $prefix = $prefix ?? ''; @endphp

<div class="space-y-4">
    <div>
        <label for="{{ $prefix }}label" class="block text-sm font-medium text-gray-700 mb-1">Label</label>
        <select name="label" id="{{ $prefix }}label"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            <option value="Home">Home</option>
            <option value="Office">Office</option>
            <option value="Other">Other</option>
        </select>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="{{ $prefix }}recipient_name"
                class="block text-sm font-medium text-gray-700 mb-1">Recipient Name</label>
            <input type="text" name="recipient_name" id="{{ $prefix }}recipient_name"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                placeholder="If different">
        </div>
        <div>
            <label for="{{ $prefix }}recipient_phone"
                class="block text-sm font-medium text-gray-700 mb-1">Recipient Phone</label>
            <input type="tel" name="recipient_phone" id="{{ $prefix }}recipient_phone"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                placeholder="If different">
        </div>
    </div>

    <div>
        <label for="{{ $prefix }}address_line_1" class="block text-sm font-medium text-gray-700 mb-1">Address Line
            1 <span class="text-red-500">*</span></label>
        <textarea name="address_line_1" id="{{ $prefix }}address_line_1" rows="2" required
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
            placeholder="Street address, building name..."></textarea>
    </div>

    <div>
        <label for="{{ $prefix }}address_line_2" class="block text-sm font-medium text-gray-700 mb-1">Address Line
            2</label>
        <input type="text" name="address_line_2" id="{{ $prefix }}address_line_2"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
            placeholder="Apartment, floor, etc.">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="{{ $prefix }}city" class="block text-sm font-medium text-gray-700 mb-1">City <span
                    class="text-red-500">*</span></label>
            <input type="text" name="city" id="{{ $prefix }}city" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                placeholder="Addis Ababa">
        </div>
        <div>
            <label for="{{ $prefix }}state"
                class="block text-sm font-medium text-gray-700 mb-1">State/Region</label>
            <input type="text" name="state" id="{{ $prefix }}state"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
        </div>
    </div>

    <div>
        <label for="{{ $prefix }}delivery_instructions"
            class="block text-sm font-medium text-gray-700 mb-1">Delivery Instructions</label>
        <textarea name="delivery_instructions" id="{{ $prefix }}delivery_instructions" rows="2"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
            placeholder="Gate code, landmarks, special instructions..."></textarea>
    </div>

    <div class="flex items-center">
        <input type="checkbox" name="is_default" id="{{ $prefix }}is_default" value="1"
            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
        <label for="{{ $prefix }}is_default" class="ml-2 text-sm text-gray-700">Set as default address</label>
    </div>
</div>
