@extends('user.layouts.app')

@section('title', 'Articles')
@section('page-title', 'Articles')

@section('content')
    <!-- Blog Section -->
    <section class="blog-section">
        <div class="blog-header">
            <h1 class="blog-title">ARTICLES</h1>
            <div class="view-toggle">
                <button class="view-toggle-btn active" id="gridViewBtn" title="Grid View">
                    <i data-lucide="grid-3x3" width="20" height="20"></i>
                </button>
                <button class="view-toggle-btn" id="listViewBtn" title="List View">
                    <i data-lucide="list" width="20" height="20"></i>
                </button>
            </div>
        </div>

        <div class="blog-grid" id="blogGrid">
            @forelse($articles as $article)
                <article class="blog-card" onclick="window.location.href = '{{ route('blog.show', $article->slug) }}' ">
                    <div class="blog-card-image">
                        @if ($article->featured_image)
                            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}">
                        @else
                            <img src="{{ asset('assets/blog-placeholder.png') }}" alt="{{ $article->title }}">
                        @endif
                    </div>
                    <div class="blog-card-content">
                        <h2 class="blog-card-title">{{ $article->title }}</h2>
                        <p class="blog-card-excerpt">{{ $article->excerpt }}</p>
                        {{-- <a href="{{ route('blog.show', $article->slug) }}" class="blog-read-more">
                            View
                            <i data-lucide="arrow-right"></i>
                        </a> --}}
                        <div class="blog-card-meta">
                            <span class="blog-meta-item">
                                <i data-lucide="eye"></i>
                                {{ $article->views_count }}
                            </span>
                            <span class="blog-meta-item like-btn {{ $article->isLikedBy(auth('user')->user()) ? 'liked' : ''}}" data-article-id="{{ $article->id }}"
                                data-liked="{{ $article->isLikedBy(auth('user')->user()) ? 'true' : 'false' }}">
                                <i data-lucide="heart"></i>
                                <span class="likes-count">{{ $article->likes_count }}</span>
                            </span>
                            <span class="blog-card-date">{{ $article->published_at->format('d.m.Y') }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="blog-empty">
                    <p>No articles found</p>
                </div>
            @endforelse
        </div>

        @if ($articles->hasPages())
            <!-- Pagination -->
            <nav class="blog-pagination">
                {{-- Previous Button --}}
                @if ($articles->onFirstPage())
                    <button class="pagination-btn" disabled>
                        <i data-lucide="chevron-left"></i>
                        Previous
                    </button>
                @else
                    <a href="{{ $articles->previousPageUrl() }}" class="pagination-btn">
                        <i data-lucide="chevron-left"></i>
                        Previous
                    </a>
                @endif

                {{-- Page Numbers --}}
                @php
                    $currentPage = $articles->currentPage();
                    $lastPage = $articles->lastPage();
                    $start = max(1, $currentPage - 2);
                    $end = min($lastPage, $currentPage + 2);
                @endphp

                @if ($start > 1)
                    <a href="{{ $articles->url(1) }}" class="pagination-btn">1</a>
                    @if ($start > 2)
                        <span class="pagination-ellipsis">...</span>
                    @endif
                @endif

                @for ($i = $start; $i <= $end; $i++)
                    <a href="{{ $articles->url($i) }}" class="pagination-btn {{ $i === $currentPage ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                @endfor

                @if ($end < $lastPage)
                    @if ($end < $lastPage - 1)
                        <span class="pagination-ellipsis">...</span>
                    @endif
                    <a href="{{ $articles->url($lastPage) }}" class="pagination-btn">{{ $lastPage }}</a>
                @endif

                {{-- Next Button --}}
                @if ($articles->hasMorePages())
                    <a href="{{ $articles->nextPageUrl() }}" class="pagination-btn">
                        Next
                        <i data-lucide="chevron-right"></i>
                    </a>
                @else
                    <button class="pagination-btn" disabled>
                        Next
                        <i data-lucide="chevron-right"></i>
                    </button>
                @endif
            </nav>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        // ========================================
        // BLOG VIEW TOGGLE FUNCTIONALITY
        // ========================================
        const gridViewBtn = document.getElementById('gridViewBtn');
        const listViewBtn = document.getElementById('listViewBtn');
        const blogGrid = document.getElementById('blogGrid');

        if (gridViewBtn && listViewBtn && blogGrid) {
            // Grid View
            gridViewBtn.addEventListener('click', function() {
                blogGrid.classList.remove('list-view');
                gridViewBtn.classList.add('active');
                listViewBtn.classList.remove('active');
                sessionStorage.setItem('blogView', 'grid');
                lucide.createIcons();
            });

            // List View
            listViewBtn.addEventListener('click', function() {
                blogGrid.classList.add('list-view');
                listViewBtn.classList.add('active');
                gridViewBtn.classList.remove('active');
                sessionStorage.setItem('blogView', 'list');
                lucide.createIcons();
            });

            // Restore saved view preference on page load
            document.addEventListener('DOMContentLoaded', function() {
                const savedView = sessionStorage.getItem('blogView');
                if (savedView === 'list') {
                    listViewBtn.click();
                }
            });
        }

        // ========================================
        // LIKE FUNCTIONALITY
        // ========================================
        document.querySelectorAll('.like-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const articleId = this.dataset.articleId;
                const isLiked = this.dataset.liked === 'true';
                const likesCountEl = this.querySelector('.likes-count');
                const heartIcon = this.querySelector('i, svg');

                fetch(`/blog/${articleId}/like`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (response.status === 401) {
                            return response.json().then(data => {
                                // Redirect to login or show message
                                if (data.redirect) {
                                    window.location.href = data.redirect;
                                }
                                throw new Error(data.message);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            this.dataset.liked = data.liked ? 'true' : 'false';
                            likesCountEl.textContent = data.likes_count;

                            if (data.liked) {
                                this.classList.add('liked');
                            } else {
                                this.classList.remove('liked');
                            }
                        }
                    })
                    .catch(error => {
                        console.log(error.message);
                    });
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        /* ========================================
           BLOG PAGE STYLES
           ======================================== */

        /* Blog Header */
        .blog-section {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .blog-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .blog-title {
            font-size: 32px;
            font-weight: 600;
            color: #333;
            position: relative;
            padding-left: 15px;
        }

        .blog-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background-color: #4a5495;
            border-radius: 2px;
        }

        /* View Toggle */
        .view-toggle {
            display: flex;
            gap: 8px;
            background: #f5f5f5;
            padding: 6px;
            border-radius: 8px;
        }

        .view-toggle-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            border-radius: 6px;
            cursor: pointer;
            color: #7c7e8d;
            transition: all 0.3s ease;
        }

        .view-toggle-btn:hover {
            color: #06d3db;
        }

        .view-toggle-btn.active {
            background: #4a5495;
            color: white;
        }

        .view-toggle-btn.active:hover {
            background: #06d3db;
        }

        /* Blog Grid Container */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            transition: all 0.3s ease;
        }

        /* Blog Grid View - Article Card */
        .blog-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .blog-card-image {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
        }

        .blog-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .blog-card:hover .blog-card-image img {
            transform: scale(1.05);
        }

        .blog-card-content {
            padding: 20px;
        }

        .blog-card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.3s ease;
        }

        .blog-card:hover .blog-card-title {
            color: #06d3db;
        }

        .blog-card-excerpt {
            font-size: 14px;
            color: #7c7e8d;
            line-height: 1.6;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .blog-card-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }

        .blog-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #7c7e8d;
        }

        .blog-meta-item i {
            width: 16px;
            height: 16px;
        }

        .blog-card-date {
            margin-left: auto;
            font-size: 13px;
            color: #7c7e8d;
        }

        /* Blog List View */
        .blog-grid.list-view {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .blog-grid.list-view .blog-card {
            display: flex;
            flex-direction: row;
        }

        .blog-grid.list-view .blog-card-image {
            width: 350px;
            min-width: 350px;
            height: 220px;
        }

        .blog-grid.list-view .blog-card-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 25px 30px;
        }

        .blog-grid.list-view .blog-card-title {
            font-size: 20px;
            -webkit-line-clamp: 2;
        }

        .blog-grid.list-view .blog-card-excerpt {
            -webkit-line-clamp: 3;
            margin-bottom: 20px;
        }

        .blog-grid.list-view .blog-card-meta {
            margin-top: auto;
        }

        /* Read More Link */
        .blog-read-more {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 500;
            color: #4a5495;
            text-decoration: none;
            transition: color 0.3s ease;
            margin-top: 10px;
        }

        .blog-read-more:hover {
            color: #06d3db;
        }

        .blog-read-more i {
            width: 16px;
            height: 16px;
            transition: transform 0.3s ease;
        }

        .blog-read-more:hover i {
            transform: translateX(4px);
        }

        /* Blog Pagination */
        .blog-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .pagination-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #e5e5e5;
            background: white;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .pagination-btn:hover {
            border-color: #06d3db;
            color: #06d3db;
        }

        .pagination-btn.active {
            background: #4a5495;
            border-color: #4a5495;
            color: white;
        }

        .pagination-btn.active:hover {
            background: #06d3db;
            border-color: #06d3db;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-btn:disabled:hover {
            border-color: #e5e5e5;
            color: #333;
        }

        .pagination-ellipsis {
            color: #7c7e8d;
            font-size: 14px;
            padding: 0 5px;
        }

        .pagination-btn i {
            width: 18px;
            height: 18px;
        }

        /* ========================================
           BLOG RESPONSIVE STYLES
           ======================================== */

        @media (max-width: 1200px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .blog-grid.list-view .blog-card-image {
                width: 300px;
                min-width: 300px;
            }
        }

        @media (max-width: 992px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .blog-grid.list-view .blog-card-image {
                width: 250px;
                min-width: 250px;
                height: 180px;
            }

            .blog-grid.list-view .blog-card-content {
                padding: 20px;
            }

            .blog-grid.list-view .blog-card-title {
                font-size: 18px;
            }
        }

        @media (max-width: 768px) {
            .blog-section {
                padding: 0 15px;
                margin: 30px auto;
            }

            .blog-header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }

            .blog-title {
                font-size: 26px;
            }

            .blog-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .blog-grid.list-view .blog-card {
                flex-direction: column;
            }

            .blog-grid.list-view .blog-card-image {
                width: 100%;
                min-width: 100%;
                height: 200px;
            }

            .blog-grid.list-view .blog-card-content {
                padding: 20px;
            }

            .blog-card-image {
                height: 180px;
            }

            .blog-card-content {
                padding: 15px;
            }

            .blog-card-title {
                font-size: 16px;
            }

            .blog-card-excerpt {
                font-size: 13px;
                -webkit-line-clamp: 2;
            }

            .blog-card-meta {
                gap: 15px;
            }

            .blog-meta-item {
                font-size: 12px;
            }

            .blog-pagination {
                gap: 6px;
                margin-top: 35px;
            }

            .pagination-btn {
                min-width: 38px;
                height: 38px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .blog-title {
                font-size: 22px;
            }

            .view-toggle-btn {
                width: 36px;
                height: 36px;
            }

            .blog-card-image {
                height: 160px;
            }

            .blog-card-meta {
                /* flex-wrap: wrap; */
                gap: 10px;
            }

            /* .blog-card-date {
                        margin-left: 0;
                        width: 100%;
                    } */

            .pagination-btn {
                min-width: 34px;
                height: 34px;
                font-size: 12px;
                padding: 0 8px;
            }
        }

        /* Like button states */
        .like-btn {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .like-btn:hover {
            transform: scale(1.05);
        }

        .like-btn.liked {
            color: #ef4444;
        }

        .like-btn.liked i,
        .like-btn.liked svg {
            fill: #ef4444;
            stroke: #ef4444;
        }

        /* Article page specific */
        .article-section {
            padding: 2rem 0;
        }

        .article-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .article-breadcrumb {
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .article-breadcrumb a {
            color: #059669;
            text-decoration: none;
        }

        .article-breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb-separator {
            margin: 0 0.5rem;
        }

        .article-header {
            margin-bottom: 2rem;
        }

        .article-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            color: #6b7280;
            font-size: 0.875rem;
        }

        .article-meta-item {
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        .article-featured-image {
            margin-bottom: 2rem;
            border-radius: 12px;
            overflow: hidden;
        }

        .article-featured-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .article-content {
            line-height: 1.8;
            font-size: 1.0625rem;
        }

        .article-footer {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .article-actions {
            display: flex;
            gap: 1rem;
        }

        .article-action-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .article-action-btn:hover {
            border-color: #059669;
            color: #059669;
        }

        .article-action-btn.liked {
            background: #fef2f2;
            border-color: #ef4444;
            color: #ef4444;
        }

        .back-to-blog {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #059669;
            text-decoration: none;
            font-weight: 500;
        }

        .back-to-blog:hover {
            text-decoration: underline;
        }

        /* Related Articles */
        .related-articles-section {
            padding: 3rem 0;
            background: #f9fafb;
        }

        .related-articles-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .related-articles-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
        }

        .related-articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        /* Empty state */
        .blog-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }
    </style>
@endpush
