@extends('admin.layouts.app')

@section('title', $article->title)
@section('page-title', 'Article Details')

@section('content')
    <div class="max-w-6xl">
        {{-- Breadcrumb --}}
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('admin.articles.index') }}" class="text-emerald-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Articles
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.articles.edit', $article) }}"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left Column --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Article Content --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    @if ($article->featured_image)
                        <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}"
                            class="w-full h-64 object-cover rounded-lg mb-6">
                    @endif

                    <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

                    <div class="flex items-center gap-4 mb-6 text-sm text-gray-500">
                        <span><i class="fas fa-user mr-1"></i> {{ $article->author->name ?? 'Unknown' }}</span>
                        <span><i class="fas fa-calendar mr-1"></i> {{ $article->created_at->format('M d, Y') }}</span>
                        <span><i class="fas fa-eye mr-1"></i> {{ number_format($article->views_count) }} views</span>
                        <span><i class="fas fa-heart text-red-400 mr-1"></i> {{ number_format($article->likes_count) }}
                        likes</span>
                        {!! $article->status_badge !!}
                    </div>

                    <div class="prose max-w-none">
                        {!! $article->content !!}
                    </div>
                </div>

                {{-- Views Chart --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-chart-line mr-2 text-emerald-600"></i> Views (Last 30 Days)
                    </h3>
                    <canvas id="viewsChart" height="100"></canvas>
                </div>
            </div>

            {{-- Right Column --}}
            <div class="space-y-6">
                {{-- Stats --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistics</h3>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Total Views</span>
                            <span class="font-semibold text-gray-900">{{ number_format($article->views_count) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Unique Visitors</span>
                            <span
                                class="font-semibold text-gray-900">{{ number_format($article->views()->distinct('ip_address')->count()) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Logged-in Views</span>
                            <span
                                class="font-semibold text-gray-900">{{ number_format($article->views()->whereNotNull('user_id')->count()) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                            <span class="text-gray-600">
                                <i class="fas fa-heart text-red-400 mr-1"></i> Total Likes
                            </span>
                            <span class="font-semibold text-red-600">{{ number_format($article->likes_count) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Article Info --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Article Info</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Status</span>
                            <span>{!! $article->status_badge !!}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Author</span>
                            <span class="text-gray-900">{{ $article->author->name ?? 'Unknown' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created</span>
                            <span class="text-gray-900">{{ $article->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Published</span>
                            <span
                                class="text-gray-900">{{ $article->published_at?->format('M d, Y H:i') ?? 'Not published' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated</span>
                            <span class="text-gray-900">{{ $article->updated_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Slug</span>
                            <span class="text-gray-900 text-xs">{{ $article->slug }}</span>
                        </div>
                    </div>
                </div>

                {{-- Recent Views --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Views</h3>

                    <div class="space-y-2 max-h-64 overflow-y-auto">
                        @forelse($article->views->take(20) as $view)
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded text-sm">
                                <div>
                                    @if ($view->user)
                                        <span class="font-medium text-gray-900">{{ $view->user->full_name }}</span>
                                    @else
                                        <span class="text-gray-500">Guest</span>
                                    @endif
                                    <span class="text-xs text-gray-400 block">{{ $view->ip_address }}</span>
                                </div>
                                <span class="text-xs text-gray-500">{{ $view->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">No views yet</p>
                        @endforelse
                    </div>
                </div>

                {{-- Recent Likes --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-heart text-red-400 mr-2"></i>Recent Likes
                    </h3>

                    <div class="space-y-2 max-h-64 overflow-y-auto">
                        @forelse($article->likes()->with('user')->latest()->take(20)->get() as $like)
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-heart text-red-400 text-xs"></i>
                                    </div>
                                    <div>
                                        <span
                                            class="font-medium text-gray-900">{{ $like->user->full_name ?? 'Unknown User' }}</span>
                                        <span class="text-xs text-gray-400 block">{{ $like->user->email ?? '' }}</span>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-500">{{ $like->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-4">No likes yet</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('viewsChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($viewsData['labels']),
                datasets: [{
                    label: 'Views',
                    data: @json($viewsData['data']),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
@endpush
