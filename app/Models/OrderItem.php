<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'vendor_id',
        'product_name',
        'product_sku',
        'product_image',
        'unit_price',
        'quantity',
        'total_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'ready' => 'Ready',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function refundItems(): HasMany
    {
        return $this->hasMany(RefundItem::class);
    }

    // Helpers
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isRefundable(): bool
    {
        return in_array($this->status, ['delivered', 'ready', 'shipped'])
            && $this->status !== 'refunded';
    }

    public function getRefundedQuantityAttribute(): int
    {
        return (int) $this->refundItems()
            ->whereHas('refund', fn($q) => $q->where('status', 'completed'))
            ->sum('quantity');
    }

    public function getRefundableQuantityAttribute(): int
    {
        return $this->quantity - $this->refunded_quantity;
    }

    /**
     * Check if item has pending refund request
     */
    public function hasPendingRefund(): bool
    {
        return $this->refundItems()
            ->whereHas('refund', fn($q) => $q->whereIn('status', ['pending', 'approved', 'processing']))
            ->exists();
    }

    /**
     * Check if item is fully refunded
     */
    public function isFullyRefunded(): bool
    {
        return $this->refunded_quantity >= $this->quantity;
    }

    /**
     * Get refund status label for display
     */
    public function getRefundStatusAttribute(): ?string
    {
        if ($this->isFullyRefunded()) {
            return 'refunded';
        }

        if ($this->hasPendingRefund()) {
            return 'return_pending';
        }

        if ($this->refunded_quantity > 0) {
            return 'partially_refunded';
        }

        return null;
    }

    /**
     * Get pending refund for this item
     */
    public function getPendingRefundAttribute()
    {
        return $this->refundItems()
            ->whereHas('refund', fn($q) => $q->whereIn('status', ['pending', 'approved', 'processing']))
            ->first()?->refund;
    }
}
