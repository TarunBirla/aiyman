<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'delivery_address_id',
        'type',
        'subtotal',
        'discount_amount',
        'coupon_id',
        'coupon_code',
        'delivery_fee',
        'total_amount',
        'payment_method_id',
        'payment_method_code',
        'payment_status',
        'payment_reference',
        'paid_at',
        'status',
        'customer_notes',
        'admin_notes',
        'placed_at',
        'confirmed_at',
        'processing_at',
        'ready_at',
        'shipped_at',
        'delivered_at',
        'completed_at',
        'cancelled_at',
        'cancellation_reason',
        'cancelled_by_type',
        'cancelled_by_id',
        'delivery_time_slot',
        'scheduled_delivery_at',
        'created_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'placed_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'processing_at' => 'datetime',
        'ready_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'scheduled_delivery_at' => 'datetime',
    ];

    const TYPES = [
        'delivery' => 'Delivery',
        'pickup' => 'Store Pickup',
    ];

    const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'ready' => 'Ready',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    const PAYMENT_STATUSES = [
        'pending' => 'Pending',
        'paid' => 'Paid',
        'failed' => 'Failed',
        'refunded' => 'Refunded',
        'partially_refunded' => 'Partially Refunded',
    ];

    const STATUS_COLORS = [
        'pending' => 'yellow',
        'confirmed' => 'blue',
        'processing' => 'indigo',
        'ready' => 'purple',
        'out_for_delivery' => 'orange',
        'delivered' => 'green',
        'completed' => 'emerald',
        'cancelled' => 'red',
    ];

    const PAYMENT_STATUS_COLORS = [
        'pending' => 'yellow',
        'paid' => 'green',
        'failed' => 'red',
        'refunded' => 'purple',
        'partially_refunded' => 'orange',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = self::generateOrderNumber();
            }
            if (empty($order->placed_at)) {
                $order->placed_at = now();
            }
        });
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryAddress(): BelongsTo
    {
        return $this->belongsTo(DeliveryAddress::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function vendorGroups(): HasMany
    {
        return $this->hasMany(OrderVendorGroup::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    // Scopes
    public function scopeOfStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeOfPaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('order_number', 'like', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
        });
    }

    public function scopeDateRange($query, $from, $to)
    {
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }
        return $query;
    }

    // Helpers
    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $date = now()->format('Ymd');

        do {
            $random = strtoupper(Str::random(4));
            $orderNumber = "{$prefix}-{$date}-{$random}";
        } while (self::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    public function isDelivery(): bool
    {
        return $this->type === 'delivery';
    }

    public function isPickup(): bool
    {
        return $this->type === 'pickup';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    public function canBeEdited(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    public function canBeRefunded(): bool
    {
        return $this->isPaid() && !$this->isCancelled() && $this->payment_status !== 'refunded';
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return self::PAYMENT_STATUS_COLORS[$this->payment_status] ?? 'gray';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getItemsCountAttribute(): int
    {
        return $this->items->sum('quantity');
    }

    public function getVendorsCountAttribute(): int
    {
        return $this->vendorGroups->count();
    }

    public function getTotalRefundedAttribute(): float
    {
        return (float) $this->refunds()->where('status', 'completed')->sum('amount');
    }

    public function getRefundableAmountAttribute(): float
    {
        return max(0, $this->total_amount - $this->total_refunded);
    }

    // Status transitions
    public function confirm(): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        $this->items()->update(['status' => 'confirmed']);
        $this->vendorGroups()->update(['status' => 'confirmed']);

        return true;
    }

    public function markProcessing(): bool
    {
        if (!in_array($this->status, ['pending', 'confirmed'])) {
            return false;
        }

        $this->update([
            'status' => 'processing',
            'processing_at' => now(),
        ]);

        return true;
    }

    public function markReady(): bool
    {
        $this->update([
            'status' => 'ready',
            'ready_at' => now(),
        ]);

        return true;
    }

    public function markOutForDelivery(): bool
    {
        if ($this->type !== 'delivery') {
            return false;
        }

        $this->update([
            'status' => 'out_for_delivery',
            'shipped_at' => now(),
        ]);

        return true;
    }

    public function markDelivered(): bool
    {
        $this->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);

        $this->items()->update(['status' => 'delivered']);
        $this->vendorGroups()->update(['status' => 'delivered']);

        return true;
    }

    public function markCompleted(): bool
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return true;
    }

    public function cancel(string $reason, string $cancelledByType, ?int $cancelledById = null): bool
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
            'cancelled_by_type' => $cancelledByType,
            'cancelled_by_id' => $cancelledById,
        ]);

        $this->items()->update(['status' => 'cancelled']);
        $this->vendorGroups()->update(['status' => 'cancelled']);

        // Restore product stock - using 'quantity' field from Product model
        foreach ($this->items as $item) {
            if ($item->product) {
                $item->product->increment('quantity', $item->quantity);
            }
        }

        return true;
    }

    public function updatePaymentStatus(string $status, ?string $reference = null): void
    {
        $data = ['payment_status' => $status];

        if ($status === 'paid') {
            $data['paid_at'] = now();
        }

        if ($reference) {
            $data['payment_reference'] = $reference;
        }

        $this->update($data);
    }

    // Get next available statuses
    public function getAvailableStatusTransitions(): array
    {
        $transitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['processing', 'cancelled'],
            'processing' => ['ready'],
            'ready' => $this->isDelivery() ? ['out_for_delivery'] : ['delivered'],
            'out_for_delivery' => ['delivered'],
            'delivered' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        return $transitions[$this->status] ?? [];
    }

    public function getFormattedDeliveryTimeAttribute(): ?string
    {
        if ($this->scheduled_delivery_at && $this->delivery_time_slot) {
            return $this->scheduled_delivery_at->format('l, M d, Y') . ' • ' . $this->delivery_time_slot;
        }

        if ($this->scheduled_delivery_at) {
            return $this->scheduled_delivery_at->format('l, M d, Y');
        }

        return $this->delivery_time_slot;
    }
}
