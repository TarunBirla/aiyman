@extends('admin.layouts.app')

@section('title', 'Edit Article')
@section('page-title', 'Edit Article')

@section('content')
    <div class="max-w-5xl">
        {{-- Breadcrumb --}}
        <div class="mb-6">
            <a href="{{ route('admin.articles.index') }}" class="text-emerald-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Articles
            </a>
        </div>

        <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data"
            id="articleForm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Left Column (2/3) --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Basic Information --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Article Content</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                                <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('title') border-red-500 @enderror"
                                    placeholder="Enter article title">
                                @error('title')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Content *</label>
                                <textarea name="content" id="content" rows="15"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('content') border-red-500 @enderror"
                                    placeholder="Write your article content...">{{ old('content', $article->content) }}</textarea>
                                @error('content')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column (1/3) --}}
                <div class="space-y-6">
                    {{-- Publish Settings --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Publish</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                                <select name="status" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    @foreach (\App\Models\Article::STATUSES as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('status', $article->status) === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Publish Date</label>
                                <input type="datetime-local" name="published_at"
                                    value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            <div class="pt-3 border-t text-sm text-gray-500">
                                <p><strong>Created:</strong> {{ $article->created_at->format('M d, Y H:i') }}</p>
                                <p><strong>Last Updated:</strong> {{ $article->updated_at->format('M d, Y H:i') }}</p>
                                <p><strong>Views:</strong> {{ number_format($article->views_count) }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Featured Image --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Featured Image</h3>

                        <div class="space-y-4">
                            @if ($article->featured_image)
                                <div id="currentImage">
                                    <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}"
                                        class="w-full h-40 object-cover rounded-lg">
                                    <p class="text-xs text-gray-500 mt-2">Current image</p>
                                </div>
                            @endif

                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center" id="dropZone">
                                <i class="fas fa-image text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-600 mb-2">
                                    {{ $article->featured_image ? 'Upload new image to replace' : 'Drag & drop or click to upload' }}
                                </p>
                                <label
                                    class="inline-block px-4 py-2 bg-emerald-600 text-white rounded-lg cursor-pointer hover:bg-emerald-700 transition text-sm">
                                    <i class="fas fa-folder-open mr-2"></i> Browse
                                    <input type="file" name="featured_image" accept="image/*" class="hidden"
                                        id="imageInput">
                                </label>
                                <p class="text-xs text-gray-500 mt-2">PNG, JPG, WEBP up to 2MB</p>
                            </div>

                            <div id="imagePreview" class="hidden">
                                <img src="" alt="Preview" class="w-full h-40 object-cover rounded-lg">
                                <button type="button" onclick="removeImage()"
                                    class="mt-2 text-sm text-red-600 hover:text-red-700">
                                    <i class="fas fa-times mr-1"></i> Cancel new image
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Submit Buttons --}}
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.articles.index') }}"
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-center">
                            Cancel
                        </a>
                        <button form="articleForm" type="submit"
                            class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-save mr-2"></i> Update
                        </button>
                    </div>

                    {{-- Delete --}}
                    <button form="deleteArticle" type="submit"
                        class="w-full px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition">
                        <i class="fas fa-trash mr-2"></i> Delete Article
                    </button>
                </div>
            </div>
        </form>
        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
            onsubmit="return confirm('Are you sure you want to delete this article?')" id="deleteArticle">
            @csrf
            @method('DELETE')
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#content',
            height: 400,
            menubar: true,
            plugins: 'lists link image table code wordcount fullscreen preview',
            toolbar: 'undo redo | formatselect | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image table | code fullscreen preview',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; line-height: 1.6; }',
            branding: false,
        });

        // Image Preview
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('imagePreview');
        const dropZone = document.getElementById('dropZone');
        const currentImage = document.getElementById('currentImage');

        imageInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.querySelector('img').src = e.target.result;
                    imagePreview.classList.remove('hidden');
                    dropZone.classList.add('hidden');
                    if (currentImage) currentImage.classList.add('hidden');
                };
                reader.readAsDataURL(e.target.files[0]);
            }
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
            if (e.dataTransfer.files.length) {
                imageInput.files = e.dataTransfer.files;
                imageInput.dispatchEvent(new Event('change'));
            }
        });

        function removeImage() {
            imageInput.value = '';
            imagePreview.classList.add('hidden');
            dropZone.classList.remove('hidden');
            if (currentImage) currentImage.classList.remove('hidden');
        }

        // Sync TinyMCE before submit
        document.getElementById('articleForm').addEventListener('submit', function() {
            tinymce.triggerSave();
        });
    </script>
@endpush
