<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $user = Auth::guard('user')->user();

        $approvedReviews = $user->reviews()
            ->with(['product.thumbnail', 'product.images', 'product.vendor', 'photos'])
            ->approved()
            ->latest()
            ->get();

        $pendingReviews = $user->reviews()
            ->with(['product.thumbnail', 'product.images', 'photos'])
            ->pending()
            ->latest()
            ->get();

        return view('user.dashboard.reviews', compact('approvedReviews', 'pendingReviews'));
    }
}
