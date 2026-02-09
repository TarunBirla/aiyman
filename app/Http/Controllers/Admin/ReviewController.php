<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewPhoto;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product.vendor', 'photos', 'approvedBy'])
            ->latest();

        // Filters
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('rating')) {
            $query->where('product_rating', $request->rating);
        }

        if ($request->filled('vendor')) {
            $query->forVendor($request->vendor);
        }

        if ($request->filled('product')) {
            $query->where('product_id', $request->product);
        }

        if ($request->filled('verified')) {
            $query->where('is_verified_purchase', $request->verified === 'yes');
        }

        $reviews = $query->paginate(20)->withQueryString();

        $vendors = Vendor::approved()->orderBy('business_name')->get(['id', 'business_name']);
        $products = Product::orderBy('name')->get(['id', 'name']);

        return view('admin.reviews.index', compact('reviews', 'vendors', 'products'));
    }

    public function create()
    {
        $products = Product::with('vendor')
            ->active()
            ->orderBy('name')
            ->get();

        $users = User::active()
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'phone']);

        return view('admin.reviews.create', compact('products', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_id' => 'nullable|exists:users,id',
            'guest_name' => 'required_without:user_id|nullable|string|max:255',
            'guest_email' => 'nullable|email|max:255',
            'product_rating' => 'required|integer|min:1|max:5',
            'service_rating' => 'nullable|integer|min:1|max:5',
            'delivery_rating' => 'nullable|integer|min:1|max:5',
            'advantages' => 'nullable|string|max:2000',
            'disadvantages' => 'nullable|string|max:2000',
            'comment' => 'nullable|string|max:5000',
            'admin_notes' => 'nullable|string|max:2000',
            'status' => 'required|in:pending,approved,rejected',
            'is_verified_purchase' => 'boolean',
            'photos' => 'nullable|array|max:' . Review::MAX_PHOTOS,
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        try {
            DB::beginTransaction();

            $review = Review::create([
                'product_id' => $validated['product_id'],
                'user_id' => $validated['user_id'] ?? null,
                'guest_name' => $validated['guest_name'] ?? null,
                'guest_email' => $validated['guest_email'] ?? null,
                'product_rating' => $validated['product_rating'],
                'service_rating' => $validated['service_rating'] ?? null,
                'delivery_rating' => $validated['delivery_rating'] ?? null,
                'advantages' => $validated['advantages'] ?? null,
                'disadvantages' => $validated['disadvantages'] ?? null,
                'comment' => $validated['comment'] ?? null,
                'admin_notes' => $validated['admin_notes'] ?? null,
                'status' => $validated['status'],
                'is_verified_purchase' => $validated['is_verified_purchase'] ?? false,
                'approved_by' => $validated['status'] === 'approved' ? auth('admin')->id() : null,
                'approved_at' => $validated['status'] === 'approved' ? now() : null,
            ]);

            // Handle photos
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $photo) {
                    $path = $photo->store('reviews/' . $review->id, 'public');

                    ReviewPhoto::create([
                        'review_id' => $review->id,
                        'photo_path' => $path,
                        'sort_order' => $index,
                    ]);
                }
            }

            DB::commit();

            flash()->success('Review created successfully.');
            return redirect()->route('admin.reviews.index');
        } catch (\Exception $e) {
            DB::rollBack();
            flash()->error('Failed to create review: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    public function show(Review $review)
    {
        $review->load(['user', 'product.vendor', 'order', 'orderItem', 'photos', 'approvedBy']);

        return view('admin.reviews.show', compact('review'));
    }

    public function edit(Review $review)
    {
        $review->load('photos');

        $products = Product::with('vendor')
            ->orderBy('name')
            ->get();

        $users = User::orderBy('full_name')
            ->get(['id', 'full_name', 'phone']);

        return view('admin.reviews.edit', compact('review', 'products', 'users'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_id' => 'nullable|exists:users,id',
            'guest_name' => 'required_without:user_id|nullable|string|max:255',
            'guest_email' => 'nullable|email|max:255',
            'product_rating' => 'required|integer|min:1|max:5',
            'service_rating' => 'nullable|integer|min:1|max:5',
            'delivery_rating' => 'nullable|integer|min:1|max:5',
            'advantages' => 'nullable|string|max:2000',
            'disadvantages' => 'nullable|string|max:2000',
            'comment' => 'nullable|string|max:5000',
            'admin_notes' => 'nullable|string|max:2000',
            'status' => 'required|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|required_if:status,rejected|string|max:1000',
            'is_verified_purchase' => 'boolean',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'remove_photos' => 'nullable|array',
            'remove_photos.*' => 'exists:review_photos,id',
        ]);

        try {
            DB::beginTransaction();

            // Handle status change
            $statusChanged = $review->status !== $validated['status'];
            $approvalData = [];

            if ($statusChanged) {
                if ($validated['status'] === 'approved') {
                    $approvalData = [
                        'approved_by' => auth('admin')->id(),
                        'approved_at' => now(),
                        'rejection_reason' => null,
                    ];
                } elseif ($validated['status'] === 'rejected') {
                    $approvalData = [
                        'approved_by' => auth('admin')->id(),
                        'approved_at' => now(),
                        'rejection_reason' => $validated['rejection_reason'] ?? null,
                    ];
                }
            }

            $review->update(array_merge([
                'product_id' => $validated['product_id'],
                'user_id' => $validated['user_id'] ?? null,
                'guest_name' => $validated['guest_name'] ?? null,
                'guest_email' => $validated['guest_email'] ?? null,
                'product_rating' => $validated['product_rating'],
                'service_rating' => $validated['service_rating'] ?? null,
                'delivery_rating' => $validated['delivery_rating'] ?? null,
                'advantages' => $validated['advantages'] ?? null,
                'disadvantages' => $validated['disadvantages'] ?? null,
                'comment' => $validated['comment'] ?? null,
                'admin_notes' => $validated['admin_notes'] ?? null,
                'status' => $validated['status'],
                'is_verified_purchase' => $validated['is_verified_purchase'] ?? false,
            ], $approvalData));

            // Remove photos
            if (!empty($validated['remove_photos'])) {
                foreach ($validated['remove_photos'] as $photoId) {
                    $photo = ReviewPhoto::find($photoId);
                    if ($photo && $photo->review_id === $review->id) {
                        $photo->deletePhoto();
                    }
                }
            }

            // Add new photos
            if ($request->hasFile('photos')) {
                $currentCount = $review->photos()->count();
                $remaining = Review::MAX_PHOTOS - $currentCount;

                foreach (array_slice($request->file('photos'), 0, $remaining) as $photo) {
                    $path = $photo->store('reviews/' . $review->id, 'public');

                    ReviewPhoto::create([
                        'review_id' => $review->id,
                        'photo_path' => $path,
                        'sort_order' => $currentCount++,
                    ]);
                }
            }

            DB::commit();

            flash()->success('Review updated successfully.');
            return redirect()->route('admin.reviews.show', $review);
        } catch (\Exception $e) {
            DB::rollBack();
            flash()->error('Failed to update review: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    public function destroy(Review $review)
    {
        try {
            // Delete photos from storage
            foreach ($review->photos as $photo) {
                $photo->deletePhoto();
            }

            $review->delete();

            flash()->success('Review deleted successfully.');
            return redirect()->route('admin.reviews.index');
        } catch (\Exception $e) {
            flash()->error('Failed to delete review: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Quick approve review
     */
    public function approve(Review $review)
    {
        $review->approve(auth('admin')->id());

        flash()->success('Review approved successfully.');
        return back();
    }

    /**
     * Quick reject review
     */
    public function reject(Request $request, Review $review)
    {
        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $review->reject(auth('admin')->id(), $validated['rejection_reason'] ?? null);

        flash()->success('Review rejected.');
        return back();
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,delete',
            'review_ids' => 'required|array',
            'review_ids.*' => 'exists:reviews,id',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $count = 0;

        foreach ($validated['review_ids'] as $id) {
            $review = Review::find($id);
            if (!$review) continue;

            switch ($validated['action']) {
                case 'approve':
                    $review->approve(auth('admin')->id());
                    $count++;
                    break;
                case 'reject':
                    $review->reject(auth('admin')->id(), $validated['rejection_reason'] ?? null);
                    $count++;
                    break;
                case 'delete':
                    foreach ($review->photos as $photo) {
                        $photo->deletePhoto();
                    }
                    $review->delete();
                    $count++;
                    break;
            }
        }

        flash()->success("{$count} reviews processed successfully.");
        return back();
    }
}
