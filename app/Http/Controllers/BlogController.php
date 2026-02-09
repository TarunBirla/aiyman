<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::published()
            ->latest('published_at')
            ->paginate(10);

        return view('user.blog.index', compact('articles'));
    }

    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Record view
        $article->recordView(
            auth('user')->id(),
            request()->ip(),
            request()->userAgent()
        );

        // Get related articles
        $relatedArticles = Article::related($article->id, 4)->get();

        // Check if current user liked the article
        $isLiked = $article->isLikedBy(auth('user')->user());

        return view('user.blog.show', compact('article', 'relatedArticles', 'isLiked'));
    }

    public function like(Article $article)
    {
        $user = auth('user')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to like articles',
                'redirect' => route('user.login'),
            ], 401);
        }

        $liked = $article->toggleLike($user);

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $article->fresh()->likes_count,
        ]);
    }
}
