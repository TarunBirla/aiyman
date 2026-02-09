{{-- resources/views/user/blog/show.blade.php --}}
@extends('user.layouts.app')

@section('title', $article->title)
@section('page-title', $article->title)

@section('content')
    <!-- Article Section -->
    <section class="article-section">
        <div class="article-container">
            {{-- Breadcrumb --}}
            <nav class="article-breadcrumb">
                <a href="{{ route('user.home') }}">
                    <i data-lucide="home" width="14" height="14"></i>
                </a>
                <span class="breadcrumb-separator">
                    <i data-lucide="chevron-right" width="14" height="14"></i>
                </span>
                <a href="{{ route('blog.index') }}">Articles</a>
                <span class="breadcrumb-separator">
                    <i data-lucide="chevron-right" width="14" height="14"></i>
                </span>
                <span class="breadcrumb-current">{{ Str::limit($article->title, 40) }}</span>
            </nav>

            {{-- Article Header --}}
            <header class="article-header">
                <h1 class="article-title">{{ $article->title }}</h1>

                <div class="article-meta">
                    <span class="article-meta-item">
                        <i data-lucide="calendar" width="16" height="16"></i>
                        {{ $article->published_at->format('d.m.Y') }}
                    </span>
                    <span class="article-meta-item">
                        <i data-lucide="eye" width="16" height="16"></i>
                        {{ number_format($article->views_count) }} views
                    </span>
                    <span class="article-meta-item like-btn {{ $isLiked ? 'liked' : '' }}" id="articleLikeBtn"
                        data-article-id="{{ $article->id }}" data-liked="{{ $isLiked ? 'true' : 'false' }}">
                        <i data-lucide="heart" width="16" height="16"></i>
                        <span class="likes-count">{{ $article->likes_count }}</span>
                    </span>
                </div>
            </header>

            {{-- Featured Image --}}
            @if ($article->featured_image)
                <div class="article-featured-image">
                    <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}">
                </div>
            @endif

            {{-- Article Content --}}
            <div class="article-content">
                {!! $article->content !!}
            </div>

            {{-- Article Footer --}}
            <footer class="article-footer">
                <div class="article-actions">
                    <button class="article-action-btn like-btn {{ $isLiked ? 'liked' : '' }}" id="articleLikeBtnFooter"
                        data-article-id="{{ $article->id }}" data-liked="{{ $isLiked ? 'true' : 'false' }}">
                        <i data-lucide="heart" width="18" height="18"></i>
                        <span>Like</span>
                        <span class="likes-count">({{ $article->likes_count }})</span>
                    </button>

                    <button class="article-action-btn share-btn" onclick="shareArticle()">
                        <i data-lucide="share-2" width="18" height="18"></i>
                        <span>Share</span>
                    </button>
                </div>

                <a href="{{ route('blog.index') }}" class="back-to-blog">
                    <i data-lucide="arrow-left" width="18" height="18"></i>
                    Back to Articles
                </a>
            </footer>
        </div>
    </section>

    {{-- Related Articles Section --}}
    @if ($relatedArticles->count() > 0)
        <section class="related-articles-section">
            <div class="related-articles-container">
                <h2 class="related-articles-title">YOU MAY ALSO LIKE</h2>

                <div class="related-articles-grid">
                    @foreach ($relatedArticles as $related)
                        <article class="blog-card"
                            onclick="window.location.href='{{ route('blog.show', $related->slug) }}'">
                            <div class="blog-card-image">
                                @if ($related->featured_image)
                                    <img src="{{ $related->featured_image_url }}" alt="{{ $related->title }}">
                                @else
                                    <img src="{{ asset('assets/blog-placeholder.png') }}" alt="{{ $related->title }}">
                                @endif
                            </div>
                            <div class="blog-card-content">
                                <h2 class="blog-card-title">{{ $related->title }}</h2>
                                <p class="blog-card-excerpt">{{ $related->excerpt }}</p>
                                <div class="blog-card-meta">
                                    <span class="blog-meta-item">
                                        <i data-lucide="eye"></i>
                                        {{ $related->views_count }}
                                    </span>
                                    <span class="blog-meta-item">
                                        <i data-lucide="heart"></i>
                                        {{ $related->likes_count }}
                                    </span>
                                    <span class="blog-card-date">{{ $related->published_at->format('d.m.Y') }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        // ========================================
        // LIKE FUNCTIONALITY
        // ========================================
        function handleLike(btn) {
            const articleId = btn.dataset.articleId;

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
                        // Update all like buttons on page
                        document.querySelectorAll('.like-btn[data-article-id="' + articleId + '"]').forEach(el => {
                            el.dataset.liked = data.liked ? 'true' : 'false';

                            const countEl = el.querySelector('.likes-count');
                            if (countEl) {
                                // Check if it's the footer button (has parentheses)
                                if (el.classList.contains('article-action-btn')) {
                                    countEl.textContent = '(' + data.likes_count + ')';
                                } else {
                                    countEl.textContent = data.likes_count;
                                }
                            }

                            if (data.liked) {
                                el.classList.add('liked');
                            } else {
                                el.classList.remove('liked');
                            }
                        });

                        lucide.createIcons();
                    }
                })
                .catch(error => {
                    console.log(error.message);
                });
        }

        // Attach event listeners to like buttons
        document.querySelectorAll('.like-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                handleLike(this);
            });
        });

        // ========================================
        // SHARE FUNCTIONALITY
        // ========================================
        function shareArticle() {
            const url = window.location.href;
            const title = @json($article->title);

            if (navigator.share) {
                navigator.share({
                    title: title,
                    url: url
                }).catch(console.error);
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(url).then(() => {
                    showToast('Link copied to clipboard!');
                }).catch(() => {
                    // Fallback for older browsers
                    const input = document.createElement('input');
                    input.value = url;
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    document.body.removeChild(input);
                    showToast('Link copied to clipboard!');
                });
            }
        }

        // Simple toast notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'toast-notification';
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => toast.classList.add('show'), 10);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    </script>
@endpush

@push('styles')
    <style>
        /* ========================================
               ARTICLE PAGE STYLES
               ======================================== */

        .article-section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px 60px;
        }

        .article-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Breadcrumb */
        .article-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 30px;
            font-size: 14px;
            color: #7c7e8d;
            flex-wrap: wrap;
        }

        .article-breadcrumb a {
            color: #7c7e8d;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: color 0.3s ease;
        }

        .article-breadcrumb a:hover {
            color: #4a5495;
        }

        .breadcrumb-separator {
            display: flex;
            align-items: center;
            color: #c5c6cc;
        }

        .breadcrumb-current {
            color: #333;
            font-weight: 500;
        }

        /* Article Header */
        .article-header {
            margin-bottom: 30px;
        }

        .article-title {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            line-height: 1.3;
            margin-bottom: 20px;
            position: relative;
            padding-left: 20px;
        }

        .article-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: linear-gradient(180deg, #4a5495 0%, #06d3db 100%);
            border-radius: 3px;
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 15px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            flex-wrap: wrap;
        }

        .article-meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #7c7e8d;
        }

        .article-meta-item i,
        .article-meta-item svg {
            color: #4a5495;
        }

        .article-meta .like-btn {
            cursor: pointer;
            padding: 8px 15px;
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e5e5;
            transition: all 0.3s ease;
        }

        .article-meta .like-btn:hover {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .article-meta .like-btn.liked {
            background: #fef2f2;
            border-color: #ef4444;
            color: #ef4444;
        }

        .article-meta .like-btn.liked i,
        .article-meta .like-btn.liked svg {
            color: #ef4444;
            fill: #ef4444;
        }

        /* Featured Image */
        .article-featured-image {
            margin-bottom: 35px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
        }

        .article-featured-image img {
            width: 100%;
            height: auto;
            display: block;
            max-height: 500px;
            object-fit: cover;
        }

        /* Article Content */
        .article-content {
            font-size: 17px;
            line-height: 1.8;
            color: #444;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-content h2 {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .article-content h3 {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin-top: 2rem;
            margin-bottom: 0.75rem;
        }

        .article-content h4 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin: 1.5rem 0;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
        }

        .article-content ul,
        .article-content ol {
            margin-bottom: 1.5rem;
            padding-left: 1.5rem;
        }

        .article-content ul {
            list-style-type: disc;
        }

        .article-content ol {
            list-style-type: decimal;
        }

        .article-content li {
            margin-bottom: 0.75rem;
            padding-left: 0.5rem;
        }

        .article-content blockquote {
            margin: 2rem 0;
            padding: 20px 25px;
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
            border-left: 4px solid #4a5495;
            border-radius: 0 10px 10px 0;
            font-style: italic;
            color: #555;
        }

        .article-content a {
            color: #4a5495;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: all 0.3s ease;
        }

        .article-content a:hover {
            color: #06d3db;
            border-bottom-color: #06d3db;
        }

        .article-content table {
            width: 100%;
            margin: 1.5rem 0;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .article-content th,
        .article-content td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        .article-content th {
            background: #4a5495;
            color: white;
            font-weight: 600;
        }

        .article-content tr:nth-child(even) {
            background: #f8f9fa;
        }

        .article-content code {
            background: #f4f4f5;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.9em;
            color: #e11d48;
        }

        .article-content pre {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            margin: 1.5rem 0;
        }

        .article-content pre code {
            background: transparent;
            color: inherit;
            padding: 0;
        }

        /* Article Footer */
        .article-footer {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .article-actions {
            display: flex;
            gap: 12px;
        }

        .article-action-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: 2px solid #e5e5e5;
            border-radius: 25px;
            background: white;
            font-size: 14px;
            font-weight: 500;
            color: #555;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .article-action-btn:hover {
            border-color: #4a5495;
            color: #4a5495;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 84, 149, 0.15);
        }

        .article-action-btn.like-btn:hover,
        .article-action-btn.like-btn.liked {
            border-color: #ef4444;
            color: #ef4444;
            background: #fef2f2;
        }

        .article-action-btn.like-btn.liked {
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.15);
        }

        .article-action-btn.like-btn.liked i,
        .article-action-btn.like-btn.liked svg {
            fill: #ef4444;
        }

        .article-action-btn.share-btn:hover {
            border-color: #06d3db;
            color: #06d3db;
            box-shadow: 0 5px 15px rgba(6, 211, 219, 0.15);
        }

        .back-to-blog {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #4a5495;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .back-to-blog:hover {
            background: #f0f1f8;
            color: #06d3db;
        }

        .back-to-blog:hover i,
        .back-to-blog:hover svg {
            transform: translateX(-3px);
        }

        .back-to-blog i,
        .back-to-blog svg {
            transition: transform 0.3s ease;
        }

        /* ========================================
               RELATED ARTICLES SECTION
               ======================================== */

        .related-articles-section {
            background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
            padding: 60px 20px;
        }

        .related-articles-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .related-articles-title {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .related-articles-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #4a5495 0%, #06d3db 100%);
            border-radius: 2px;
        }

        .related-articles-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        /* Blog Card Styles (reused from index) */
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
            height: 180px;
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
            padding: 18px;
        }

        .blog-card-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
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
            font-size: 13px;
            color: #7c7e8d;
            line-height: 1.5;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .blog-card-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-top: 12px;
            border-top: 1px solid #f0f0f0;
        }

        .blog-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: #7c7e8d;
        }

        .blog-meta-item i,
        .blog-meta-item svg {
            width: 14px;
            height: 14px;
        }

        .blog-card-date {
            margin-left: auto;
            font-size: 12px;
            color: #7c7e8d;
        }

        /* Toast Notification */
        .toast-notification {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: #333;
            color: white;
            padding: 14px 28px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .toast-notification.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* ========================================
               RESPONSIVE STYLES
               ======================================== */

        @media (max-width: 1200px) {
            .related-articles-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 992px) {
            .article-title {
                font-size: 30px;
            }

            .article-content {
                font-size: 16px;
            }

            .article-content h2 {
                font-size: 24px;
            }

            .article-content h3 {
                font-size: 20px;
            }

            .related-articles-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .article-section {
                padding: 30px 15px 50px;
            }

            .article-breadcrumb {
                font-size: 13px;
                margin-bottom: 25px;
            }

            .article-title {
                font-size: 26px;
                padding-left: 15px;
            }

            .article-title::before {
                width: 4px;
            }

            .article-meta {
                gap: 15px;
                padding: 12px 15px;
            }

            .article-meta-item {
                font-size: 13px;
            }

            .article-featured-image {
                margin-bottom: 25px;
                border-radius: 10px;
            }

            .article-content {
                font-size: 15px;
                line-height: 1.7;
            }

            .article-content h2 {
                font-size: 22px;
                margin-top: 2rem;
            }

            .article-content h3 {
                font-size: 18px;
            }

            .article-footer {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
                margin-top: 40px;
                padding-top: 25px;
            }

            .article-actions {
                justify-content: center;
            }

            .article-action-btn {
                padding: 10px 20px;
                font-size: 13px;
            }

            .back-to-blog {
                justify-content: center;
            }

            .related-articles-section {
                padding: 50px 15px;
            }

            .related-articles-title {
                font-size: 24px;
                margin-bottom: 35px;
            }

            .related-articles-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .blog-card-image {
                height: 200px;
            }
        }

        @media (max-width: 480px) {
            .article-title {
                font-size: 22px;
            }

            .article-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .article-meta .like-btn {
                align-self: flex-start;
            }

            .article-actions {
                flex-direction: column;
                width: 100%;
            }

            .article-action-btn {
                width: 100%;
                justify-content: center;
            }

            .blog-card-content {
                padding: 15px;
            }

            .blog-card-title {
                font-size: 15px;
            }
        }
    </style>
@endpush
