<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $vendor = auth('vendor')->user();

        $query = Review::with(['user', 'product', 'photos'])
            ->forVendor($vendor->id)
            ->approved()
            ->latest();

        // Filters
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('rating')) {
            $query->where('product_rating', $request->rating);
        }

        if ($request->filled('product')) {
            $query->where('product_id', $request->product);
        }

        if ($request->filled('response')) {
            if ($request->response === 'awaiting') {
                $query->whereNull('vendor_response');
            } elseif ($request->response === 'responded') {
                $query->whereNotNull('vendor_response');
            }
        }

        $reviews = $query->paginate(20)->withQueryString();

        $products = Product::where('vendor_id', $vendor->id)
            ->orderBy('name')
            ->get(['id', 'name']);

        // Stats
        $stats = [
            'total' => Review::forVendor($vendor->id)->approved()->count(),
            'average' => $vendor->average_rating,
            'five_star' => Review::forVendor($vendor->id)->approved()->where('product_rating', 5)->count(),
            'with_photos' => Review::forVendor($vendor->id)->approved()->whereHas('photos')->count(),
            'awaiting_response' => Review::forVendor($vendor->id)->approved()->whereNull('vendor_response')->count(),
            'responded' => Review::forVendor($vendor->id)->approved()->whereNotNull('vendor_response')->count(),
        ];

        return view('vendor.reviews.index', compact('reviews', 'products', 'stats'));
    }

    public function show(Review $review)
    {
        $vendor = auth('vendor')->user();

        // Ensure review belongs to vendor's product
        if ($review->product->vendor_id !== $vendor->id) {
            abort(403);
        }

        // Vendors can only see approved reviews
        if (!$review->isApproved()) {
            abort(404);
        }

        $review->load(['user', 'product', 'photos', 'order']);

        return view('vendor.reviews.show', compact('review'));
    }

    public function respond(Request $request, Review $review)
    {
        $vendor = auth('vendor')->user();

        // Ensure review belongs to vendor's product
        if ($review->product->vendor_id !== $vendor->id) {
            abort(403);
        }

        // Vendors can only respond to approved reviews
        if (!$review->isApproved()) {
            abort(404);
        }

        $request->validate([
            'vendor_response' => 'required|string|min:10|max:2000',
        ], [
            'vendor_response.required' => 'Please enter your response.',
            'vendor_response.min' => 'Response must be at least 10 characters.',
            'vendor_response.max' => 'Response cannot exceed 2000 characters.',
        ]);

        $review->update([
            'vendor_response' => $request->vendor_response,
            'vendor_responded_at' => now(),
        ]);

        return redirect()
            ->route('vendor.reviews.show', $review)
            ->with('success', 'Your response has been posted successfully.');
    }

    public function updateResponse(Request $request, Review $review)
    {
        $vendor = auth('vendor')->user();

        // Ensure review belongs to vendor's product
        if ($review->product->vendor_id !== $vendor->id) {
            abort(403);
        }

        // Vendors can only respond to approved reviews
        if (!$review->isApproved()) {
            abort(404);
        }

        // Must have existing response to update
        if (!$review->vendor_response) {
            return redirect()
                ->route('vendor.reviews.show', $review)
                ->with('error', 'No response to update.');
        }

        $request->validate([
            'vendor_response' => 'required|string|min:10|max:2000',
        ], [
            'vendor_response.required' => 'Please enter your response.',
            'vendor_response.min' => 'Response must be at least 10 characters.',
            'vendor_response.max' => 'Response cannot exceed 2000 characters.',
        ]);

        $review->update([
            'vendor_response' => $request->vendor_response,
            'vendor_responded_at' => now(),
        ]);

        return redirect()
            ->route('vendor.reviews.show', $review)
            ->with('success', 'Your response has been updated successfully.');
    }

    public function deleteResponse(Review $review)
    {
        $vendor = auth('vendor')->user();

        // Ensure review belongs to vendor's product
        if ($review->product->vendor_id !== $vendor->id) {
            abort(403);
        }

        if (!$review->vendor_response) {
            return redirect()
                ->route('vendor.reviews.show', $review)
                ->with('error', 'No response to delete.');
        }

        $review->update([
            'vendor_response' => null,
            'vendor_responded_at' => null,
        ]);

        return redirect()
            ->route('vendor.reviews.show', $review)
            ->with('success', 'Your response has been deleted.');
    }
}
