@extends('admin.layouts.app')

@section('title', 'Articles')
@section('page-title', 'Articles')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">All Articles</h2>
                <p class="text-sm text-gray-500">Manage your blog articles</p>
            </div>
            <a href="{{ route('admin.articles.create') }}"
                class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                <i class="fas fa-plus mr-2"></i> New Article
            </a>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-xl shadow-sm p-4">
            <form method="GET" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">All Status</option>
                        @foreach (\App\Models\Article::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-search mr-2"></i> Filter
                </button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.articles.index') }}"
                        class="px-4 py-2 text-gray-600 hover:text-gray-800 transition">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        {{-- Articles Table --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Article</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Author</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Views</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Likes</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($articles as $article)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if ($article->featured_image)
                                        <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}"
                                            class="w-12 h-12 object-cover rounded-lg mr-3">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 rounded-lg mr-3 flex items-center justify-center">
                                            <i class="fas fa-newspaper text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-medium text-gray-900">{{ Str::limit($article->title, 50) }}</div>
                                        <div class="text-sm text-gray-500">{{ $article->excerpt }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $article->author->name ?? 'Unknown' }}
                            </td>
                            <td class="px-6 py-4">
                                {!! $article->status_badge !!}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <i class="fas fa-eye text-gray-400 mr-1"></i>
                                {{ number_format($article->views_count) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <i class="fas fa-heart text-red-400 mr-1"></i>
                                {{ number_format($article->likes_count) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $article->created_at->format('M d, Y') }}
                                @if ($article->published_at)
                                    <div class="text-xs text-gray-400">
                                        Published: {{ $article->published_at->format('M d, Y') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.articles.show', $article) }}"
                                        class="p-2 text-gray-600 hover:text-emerald-600 transition" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                        class="p-2 text-gray-600 hover:text-blue-600 transition" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Are you sure you want to delete this article?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-600 hover:text-red-600 transition"
                                            title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-newspaper text-4xl mb-3 text-gray-300"></i>
                                <p>No articles found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($articles->hasPages())
            <div class="mt-4">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
@endsection
