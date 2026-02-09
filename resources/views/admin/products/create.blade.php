{{-- resources/views/admin/products/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', $duplicate ? 'Duplicate Product' : 'Create Product')
@section('page-title', $duplicate ? 'Duplicate Product' : 'Create Product')

@section('content')

    <div class="max-w-6xl">

        {{-- Breadcrumb --}}
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('admin.products.index') }}" class="text-emerald-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Products
            </a>
            @if ($duplicate)
                <span class="text-sm text-gray-500">
                    <i class="fas fa-copy mr-1"></i> Duplicating from: <strong>{{ $duplicate->name }}</strong>
                </span>
            @endif
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Left Column (2/3) --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Basic Information --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                                <input type="text" name="name"
                                    value="{{ old('name', $duplicate ? $duplicate->name . ' (Copy)' : '') }}" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                           @error('name') border-red-500 @enderror"
                                    placeholder="e.g., Paracetamol 500mg Tablets">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
                                    <input type="text" name="sku" value="{{ old('sku') }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                        placeholder="Leave blank to auto-generate">
                                    <p class="text-xs text-gray-500 mt-1">Auto-generated if left empty</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                    <select name="category_id"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id', $duplicate?->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                            @foreach ($category->children as $child)
                                                <option value="{{ $child->id }}"
                                                    {{ old('category_id', $duplicate?->category_id) == $child->id ? 'selected' : '' }}>
                                                    &nbsp;&nbsp;└ {{ $child->name }}
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                                <textarea name="short_description" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Brief summary (shown in product listings)">{{ old('short_description', $duplicate?->short_description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Medicine Details --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Medicine Details</h3>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dosage</label>
                                <input type="text" name="dosage" value="{{ old('dosage', $duplicate?->dosage) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="e.g., 500mg, 10ml">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dosage Form</label>
                                <select name="dosage_form"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    <option value="">Select Form</option>
                                    @foreach (\App\Models\Product::DOSAGE_FORMS as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('dosage_form', $duplicate?->dosage_form) === $key ? 'selected' : '' }}>
                                            {{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Manufacturer</label>
                                <input type="text" name="manufacturer"
                                    value="{{ old('manufacturer', $duplicate?->manufacturer) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                                <input type="text" name="brand" value="{{ old('brand', $duplicate?->brand) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Ingredients</label>
                                <textarea name="ingredients" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Active ingredients and their quantities">{{ old('ingredients', $duplicate?->ingredients) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Warnings</label>
                                <textarea name="warnings" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Side effects, contraindications...">{{ old('warnings', $duplicate?->warnings) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Storage Instructions</label>
                                <textarea name="storage_instructions" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Store in cool, dry place...">{{ old('storage_instructions', $duplicate?->storage_instructions) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Product Images --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Product Images</h3>

                        {{-- Show original images if duplicating --}}
                        @if ($duplicate && $duplicate->images->count() > 0)
                            <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-sm text-yellow-800 mb-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Original product has {{ $duplicate->images->count() }} image(s). Images are not copied
                                    - please upload new images.
                                </p>
                                <div class="flex gap-2">
                                    @foreach ($duplicate->images->take(4) as $image)
                                        <img src="{{ $image->url }}" alt="Original"
                                            class="w-16 h-16 object-cover rounded opacity-50">
                                    @endforeach
                                    @if ($duplicate->images->count() > 4)
                                        <div
                                            class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center text-gray-500 text-sm">
                                            +{{ $duplicate->images->count() - 4 }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center" id="dropZone">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-600 mb-2">Drag and drop images here or</p>
                            <label
                                class="inline-block px-4 py-2 bg-emerald-600 text-white rounded-lg cursor-pointer hover:bg-emerald-700 transition">
                                <i class="fas fa-folder-open mr-2"></i> Browse Files
                                <input type="file" name="images[]" multiple accept="image/*" class="hidden"
                                    id="imageInput">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">PNG, JPG, WEBP up to 2MB each. First image will be the
                                thumbnail.</p>
                        </div>

                        <div id="imagePreview" class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 hidden"></div>
                    </div>

                    {{-- Dynamic Descriptions --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Product Descriptions</h3>
                            <button type="button" onclick="addDescriptionSection()"
                                class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm hover:bg-emerald-200 transition">
                                <i class="fas fa-plus mr-1"></i> Add Section
                            </button>
                        </div>

                        <div id="descriptionsContainer" class="space-y-4">
                            @if ($duplicate && $duplicate->descriptions->count() > 0)
                                @foreach ($duplicate->descriptions as $index => $description)
                                    <div class="description-section border rounded-lg p-4"
                                        data-index="{{ $index }}">
                                        <div class="flex items-center justify-between mb-3">
                                            <input type="text" name="descriptions[{{ $index }}][title]"
                                                value="{{ old("descriptions.{$index}.title", $description->title) }}"
                                                class="flex-1 px-3 py-1 border border-gray-300 rounded-lg text-sm font-medium focus:ring-2 focus:ring-emerald-500"
                                                placeholder="Section Title">
                                            <button type="button" onclick="removeDescriptionSection(this)"
                                                class="ml-2 text-red-500 hover:text-red-700 {{ $index === 0 ? 'hidden' : '' }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <textarea name="descriptions[{{ $index }}][content]" rows="6"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 richtext"
                                            placeholder="Enter content...">{{ old("descriptions.{$index}.content", $description->content) }}</textarea>
                                    </div>
                                @endforeach
                            @else
                                <div class="description-section border rounded-lg p-4" data-index="0">
                                    <div class="flex items-center justify-between mb-3">
                                        <input type="text" name="descriptions[0][title]"
                                            value="{{ old('descriptions.0.title', 'Description') }}"
                                            class="flex-1 px-3 py-1 border border-gray-300 rounded-lg text-sm font-medium focus:ring-2 focus:ring-emerald-500"
                                            placeholder="Section Title">
                                        <button type="button" onclick="removeDescriptionSection(this)"
                                            class="ml-2 text-red-500 hover:text-red-700 hidden">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <textarea name="descriptions[0][content]" rows="6"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 richtext"
                                        placeholder="Enter detailed description...">{{ old('descriptions.0.content') }}</textarea>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Right Column (1/3) --}}
                <div class="space-y-6">

                    {{-- Vendor & Status --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Publish</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Vendor *</label>
                                <select name="vendor_id" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                           @error('vendor_id') border-red-500 @enderror">
                                    <option value="">Select Vendor</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}"
                                            {{ old('vendor_id', $duplicate?->vendor_id) == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->business_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vendor_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                                <select name="status" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    @foreach (\App\Models\Product::STATUSES as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('status', 'draft') === $key ? 'selected' : '' }}>{{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-gray-500 mt-1">New products default to draft status</p>
                            </div>

                            <div class="flex items-center justify-between py-2 border-t">
                                <span class="text-sm text-gray-700">Featured Product</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_featured" value="1"
                                        {{ old('is_featured', $duplicate?->is_featured) ? 'checked' : '' }}
                                        class="sr-only peer">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600">
                                    </div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between py-2 border-t">
                                <span class="text-sm text-gray-700">Requires Prescription</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="requires_prescription" value="1"
                                        {{ old('requires_prescription', $duplicate?->requires_prescription) ? 'checked' : '' }}
                                        class="sr-only peer">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600">
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Pricing --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Pricing</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Regular Price (UZS) *</label>
                                <input type="number" name="price" value="{{ old('price', $duplicate?->price) }}"
                                    step="0.01" min="0" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                           @error('price') border-red-500 @enderror"
                                    placeholder="0.00">
                                @error('price')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Sale Price (UZS)</label>
                                <input type="number" name="sale_price"
                                    value="{{ old('sale_price', $duplicate?->sale_price) }}" step="0.01"
                                    min="0"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="0.00">
                            </div>
                            <div class="grid grid-cols-1 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Sale Starts</label>
                                    <input type="datetime-local" form="productForm" name="sale_starts_at"
                                        value="{{ old('sale_starts_at') }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Sale Ends</label>
                                    <input type="datetime-local" form="productForm" name="sale_ends_at"
                                        value="{{ old('sale_ends_at') }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Inventory --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Inventory</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                                <input type="number" name="quantity" value="{{ old('quantity', 0) }}" min="0"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @if ($duplicate)
                                    <p class="text-xs text-yellow-600 mt-1">
                                        <i class="fas fa-info-circle mr-1"></i> Original had {{ $duplicate->quantity }}
                                        units - reset to 0
                                    </p>
                                @endif
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Low Stock Alert
                                    Threshold</label>
                                <input type="number" name="low_stock_threshold"
                                    value="{{ old('low_stock_threshold', $duplicate?->low_stock_threshold ?? 10) }}"
                                    min="0"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                                <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @if ($duplicate && $duplicate->expiry_date)
                                    <p class="text-xs text-yellow-600 mt-1">
                                        <i class="fas fa-info-circle mr-1"></i> Original expiry:
                                        {{ $duplicate->expiry_date->format('M d, Y') }} - please set new date
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.products.index') }}"
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-center">
                            Cancel
                        </a>
                        <button type="submit"
                            class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-save mr-2"></i> {{ $duplicate ? 'Create Copy' : 'Create' }}
                        </button>
                    </div>

                    @if ($duplicate)
                        <div class="text-center">
                            <a href="{{ route('admin.products.show', $duplicate) }}"
                                class="text-sm text-gray-500 hover:text-emerald-600">
                                <i class="fas fa-eye mr-1"></i> View Original Product
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '.richtext',
            height: 200,
            menubar: false,
            plugins: 'lists link image table code',
            toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link image table | code',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }',
            branding: false,
        });

        // Image Upload Preview
        let selectedImages = [];
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('imagePreview');
        const dropZone = document.getElementById('dropZone');

        imageInput.addEventListener('change', function(e) {
            handleFiles(e.target.files);
        });

        // Drag and drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-emerald-500', 'bg-emerald-50');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-emerald-500', 'bg-emerald-50');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-emerald-500', 'bg-emerald-50');
            handleFiles(e.dataTransfer.files);
        });

        function handleFiles(files) {
            for (let file of files) {
                if (file.type.startsWith('image/')) {
                    selectedImages.push(file);
                }
            }
            updatePreview();
        }

        function updatePreview() {
            if (selectedImages.length === 0) {
                imagePreview.classList.add('hidden');
                return;
            }

            imagePreview.classList.remove('hidden');
            imagePreview.innerHTML = '';

            selectedImages.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative group';
                    div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-28 object-cover rounded-lg ${index === 0 ? 'ring-2 ring-emerald-500' : ''}">
                    ${index === 0 ? '<span class="absolute top-2 left-2 bg-emerald-500 text-white text-xs px-2 py-0.5 rounded">Thumbnail</span>' : ''}
                    <button type="button" onclick="removeImage(${index})" class="absolute top-2 right-2 p-1 bg-red-500 text-white rounded opacity-0 group-hover:opacity-100 transition">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                `;
                    imagePreview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });

            // Update file input
            const dataTransfer = new DataTransfer();
            selectedImages.forEach(file => dataTransfer.items.add(file));
            imageInput.files = dataTransfer.files;
        }

        function removeImage(index) {
            selectedImages.splice(index, 1);
            updatePreview();
        }

        // Dynamic Descriptions
        let descriptionCount =
            {{ $duplicate && $duplicate->descriptions->count() > 0 ? $duplicate->descriptions->count() : 1 }};

        function addDescriptionSection() {
            const container = document.getElementById('descriptionsContainer');
            const index = descriptionCount++;

            const div = document.createElement('div');
            div.className = 'description-section border rounded-lg p-4';
            div.dataset.index = index;
            div.innerHTML = `
            <div class="flex items-center justify-between mb-3">
                <input type="text" name="descriptions[${index}][title]" 
                    class="flex-1 px-3 py-1 border border-gray-300 rounded-lg text-sm font-medium focus:ring-2 focus:ring-emerald-500"
                    placeholder="Section Title (e.g., Instructions, Side Effects)">
                <button type="button" onclick="removeDescriptionSection(this)" class="ml-2 text-red-500 hover:text-red-700">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <textarea name="descriptions[${index}][content]" rows="6" id="desc_${index}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                placeholder="Enter content..."></textarea>
        `;
            container.appendChild(div);

            // Initialize TinyMCE for new textarea
            tinymce.init({
                selector: `#desc_${index}`,
                height: 200,
                menubar: false,
                plugins: 'lists link image table code',
                toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link image table | code',
                content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }',
                branding: false,
            });
        }

        function removeDescriptionSection(button) {
            const section = button.closest('.description-section');
            const textarea = section.querySelector('textarea');
            const editorId = textarea.id;

            if (tinymce.get(editorId)) {
                tinymce.get(editorId).remove();
            }
            section.remove();
        }

        // Sync TinyMCE before submit
        document.getElementById('productForm').addEventListener('submit', function() {
            tinymce.triggerSave();
        });
    </script>
@endpush
