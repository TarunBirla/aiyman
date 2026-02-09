<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Refund extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'refund_number',
        'order_id',
        'user_id',
        'vendor_id',
        'type',
        'amount',
        'status',
        'reason',
        'reason_details',
        'admin_notes',
        'vendor_notes',
        'rejection_reason',
        'processed_by',
        'processed_by_type',
        'processed_at',
        'completed_at',
        'refund_reference',
        'refund_method',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    const TYPES = [
        'full' => 'Full Refund',
        'partial' => 'Partial Refund',
    ];

    const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'processing' => 'Processing',
        'completed' => 'Completed',
        'rejected' => 'Rejected',
    ];

    const REASONS = [
        'damaged_product' => 'Damaged Product',
        'wrong_product' => 'Wrong Product Received',
        'product_not_as_described' => 'Product Not as Described',
        'late_delivery' => 'Late Delivery',
        'order_cancelled' => 'Order Cancelled',
        'customer_request' => 'Customer Request',
        'other' => 'Other',
    ];

    const REFUND_METHODS = [
        'original_payment' => 'Original Payment Method',
        'bank_transfer' => 'Bank Transfer',
    ];

    const STATUS_COLORS = [
        'pending' => 'yellow',
        'approved' => 'blue',
        'processing' => 'indigo',
        'completed' => 'green',
        'rejected' => 'red',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($refund) {
            if (empty($refund->refund_number)) {
                $refund->refund_number = self::generateRefundNumber();
            }
        });
    }

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function processor(): BelongsTo
    {
        if ($this->processed_by_type === 'vendor') {
            return $this->belongsTo(Vendor::class, 'processed_by');
        }
        return $this->belongsTo(Admin::class, 'processed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(RefundItem::class);
    }

    // Scopes
    public function scopeOfStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForVendor($query, $vendorId)
    {
        return $query->where(function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId)
                ->orWhereHas('items.orderItem', fn($q) => $q->where('vendor_id', $vendorId));
        });
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('refund_number', 'like', "%{$search}%")
                ->orWhereHas('order', fn($q) => $q->where('order_number', 'like', "%{$search}%"))
                ->orWhereHas('user', fn($q) => $q->where('full_name', 'like', "%{$search}%"));
        });
    }

    // Helpers
    public static function generateRefundNumber(): string
    {
        $prefix = 'REF';
        $date = now()->format('Ymd');

        do {
            $random = strtoupper(Str::random(4));
            $refundNumber = "{$prefix}-{$date}-{$random}";
        } while (self::where('refund_number', $refundNumber)->exists());

        return $refundNumber;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    public function getReasonLabelAttribute(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    // Vendor methods
    public function approveByVendor(int $vendorId): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->update([
            'status' => 'approved',
            'processed_by' => $vendorId,
            'processed_by_type' => 'vendor',
            'processed_at' => now(),
        ]);

        return true;
    }

    public function rejectByVendor(int $vendorId, string $reason): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'processed_by' => $vendorId,
            'processed_by_type' => 'vendor',
            'processed_at' => now(),
        ]);

        return true;
    }

    // Admin methods
    public function approve(int $adminId): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->update([
            'status' => 'approved',
            'processed_by' => $adminId,
            'processed_by_type' => 'admin',
            'processed_at' => now(),
        ]);

        return true;
    }

    public function reject(int $adminId, string $reason): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'processed_by' => $adminId,
            'processed_by_type' => 'admin',
            'processed_at' => now(),
        ]);

        return true;
    }

    public function markProcessing(): bool
    {
        if ($this->status !== 'approved') {
            return false;
        }

        $this->update(['status' => 'processing']);

        return true;
    }

    public function complete(string $method, ?string $reference = null): bool
    {
        if (!in_array($this->status, ['approved', 'processing'])) {
            return false;
        }

        $this->update([
            'status' => 'completed',
            'refund_method' => $method,
            'refund_reference' => $reference,
            'completed_at' => now(),
        ]);

        // Update order items status
        foreach ($this->items as $refundItem) {
            if ($refundItem->orderItem && $refundItem->orderItem->refundable_quantity <= 0) {
                $refundItem->orderItem->update(['status' => 'refunded']);
            }
        }

        // Update order payment status
        $order = $this->order;
        if ($order) {
            $totalRefunded = $order->total_refunded;

            if ($totalRefunded >= $order->total_amount) {
                $order->updatePaymentStatus('refunded');
            } else {
                $order->updatePaymentStatus('partially_refunded');
            }
        }

        return true;
    }

    // Check if refund belongs to specific vendor
    public function belongsToVendor(int $vendorId): bool
    {
        if ($this->vendor_id === $vendorId) {
            return true;
        }

        return $this->items()->whereHas('orderItem', fn($q) => $q->where('vendor_id', $vendorId))->exists();
    }

    // Get items for specific vendor
    public function getVendorItems(int $vendorId)
    {
        return $this->items()->whereHas('orderItem', fn($q) => $q->where('vendor_id', $vendorId))->get();
    }

    // Get vendor amount (sum of vendor's items in this refund)
    public function getVendorAmount(int $vendorId): float
    {
        return (float) $this->items()
            ->whereHas('orderItem', fn($q) => $q->where('vendor_id', $vendorId))
            ->sum('amount');
    }

    public function getProcessorNameAttribute(): ?string
    {
        if (!$this->processed_by) {
            return null;
        }

        if ($this->processed_by_type === 'vendor') {
            return Vendor::find($this->processed_by)?->business_name;
        }

        return Admin::find($this->processed_by)?->name;
    }
}
