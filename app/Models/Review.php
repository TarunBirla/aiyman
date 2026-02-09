<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Review extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'order_item_id',
        'product_rating',
        'service_rating',
        'delivery_rating',
        'advantages',
        'disadvantages',
        'comment',
        'status',
        'admin_notes',
        'rejection_reason',
        'approved_by',
        'approved_at',
        'is_verified_purchase',
        'guest_name',
        'guest_email',
        'vendor_response',
        'vendor_responded_at',
    ];

    protected $casts = [
        'product_rating' => 'integer',
        'service_rating' => 'integer',
        'delivery_rating' => 'integer',
        'is_verified_purchase' => 'boolean',
        'approved_at' => 'datetime',
        'vendor_responded_at' => 'datetime',
    ];

    const STATUSES = [
        'pending' => 'Pending Review',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    const MAX_PHOTOS = 6;

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ReviewPhoto::class)->orderBy('sort_order');
    }

    // ========================================
    // SCOPES
    // ========================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeVerifiedPurchase($query)
    {
        return $query->where('is_verified_purchase', true);
    }

    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeForVendor($query, $vendorId)
    {
        return $query->whereHas('product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        });
    }

    public function scopeWithRating($query, $rating)
    {
        return $query->where('product_rating', $rating);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('comment', 'like', "%{$search}%")
                ->orWhere('advantages', 'like', "%{$search}%")
                ->orWhere('disadvantages', 'like', "%{$search}%")
                ->orWhere('guest_name', 'like', "%{$search}%")
                ->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('full_name', 'like', "%{$search}%");
                })
                ->orWhereHas('product', function ($pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%");
                });
        });
    }

    // ========================================
    // HELPERS
    // ========================================

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getReviewerNameAttribute(): string
    {
        if ($this->user) {
            return $this->user->full_name;
        }
        return $this->guest_name ?? 'Anonymous';
    }

    public function getReviewerEmailAttribute(): ?string
    {
        if ($this->user) {
            return $this->user->email;
        }
        return $this->guest_email;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>',
            'approved' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Approved</span>',
            'rejected' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Rejected</span>',
            default => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Unknown</span>',
        };
    }

    public function getAverageRatingAttribute(): float
    {
        $ratings = array_filter([
            $this->product_rating,
            $this->service_rating,
            $this->delivery_rating,
        ]);

        return count($ratings) > 0 ? round(array_sum($ratings) / count($ratings), 1) : 0;
    }

    public function hasPhotos(): bool
    {
        return $this->photos()->exists();
    }

    public function canAddMorePhotos(): bool
    {
        return $this->photos()->count() < self::MAX_PHOTOS;
    }

    public function getRemainingPhotoSlots(): int
    {
        return max(0, self::MAX_PHOTOS - $this->photos()->count());
    }

    /**
     * Approve the review
     */
    public function approve(int $adminId): bool
    {
        return $this->update([
            'status' => 'approved',
            'approved_by' => $adminId,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    /**
     * Reject the review
     */
    public function reject(int $adminId, ?string $reason = null): bool
    {
        return $this->update([
            'status' => 'rejected',
            'approved_by' => $adminId,
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    /**
     * Check if user has already reviewed this product
     */
    public static function userHasReviewed(int $userId, int $productId): bool
    {
        return static::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Get product's average rating (approved reviews only)
     */
    public static function getProductAverageRating(int $productId): ?float
    {
        $avg = static::approved()
            ->where('product_id', $productId)
            ->avg('product_rating');

        return $avg ? round($avg, 1) : null;
    }

    /**
     * Get product's rating breakdown
     */
    public static function getProductRatingBreakdown(int $productId): array
    {
        $breakdown = [];

        for ($i = 5; $i >= 1; $i--) {
            $breakdown[$i] = static::approved()
                ->where('product_id', $productId)
                ->where('product_rating', $i)
                ->count();
        }

        return $breakdown;
    }

    public function hasVendorResponse(): bool
    {
        return !empty($this->vendor_response);
    }
}
