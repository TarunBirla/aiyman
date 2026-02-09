<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class OrderVendorGroup extends Model
{
    protected $fillable = [
        'order_id',
        'vendor_id',
        'subtotal',
        'status',
        'pickup_status',
        'pickup_code',
        'ready_for_pickup_at',
        'picked_up_at',
        'tracking_number',
        'shipped_at',
        'delivered_at',
        'vendor_notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'ready_for_pickup_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'ready' => 'Ready',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    const PICKUP_STATUSES = [
        'pending' => 'Pending',
        'ready_for_pickup' => 'Ready for Pickup',
        'picked_up' => 'Picked Up',
    ];

    const PICKUP_STATUS_COLORS = [
        'pending' => 'yellow',
        'ready_for_pickup' => 'blue',
        'picked_up' => 'green',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($group) {
            if ($group->order && $group->order->isPickup() && empty($group->pickup_code)) {
                $group->pickup_code = self::generatePickupCode();
                $group->pickup_status = 'pending';
            }
        });
    }

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id')
            ->where('vendor_id', $this->vendor_id);
    }

    // Helpers
    public static function generatePickupCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (self::where('pickup_code', $code)->exists());
        
        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getPickupStatusLabelAttribute(): string
    {
        return self::PICKUP_STATUSES[$this->pickup_status] ?? $this->pickup_status;
    }

    public function getPickupStatusColorAttribute(): string
    {
        return self::PICKUP_STATUS_COLORS[$this->pickup_status] ?? 'gray';
    }

    public function markReadyForPickup(): bool
    {
        if ($this->pickup_status !== 'pending') {
            return false;
        }
        
        $this->update([
            'status' => 'ready',
            'pickup_status' => 'ready_for_pickup',
            'ready_for_pickup_at' => now(),
        ]);
        
        // Check if all vendor groups are ready
        $this->checkAndUpdateOrderStatus();
        
        return true;
    }

    public function markPickedUp(): bool
    {
        if ($this->pickup_status !== 'ready_for_pickup') {
            return false;
        }
        
        $this->update([
            'status' => 'delivered',
            'pickup_status' => 'picked_up',
            'picked_up_at' => now(),
        ]);
        
        // Update items status
        OrderItem::where('order_id', $this->order_id)
            ->where('vendor_id', $this->vendor_id)
            ->update(['status' => 'delivered']);
        
        // Check if all vendor groups are picked up
        $this->checkAndUpdateOrderStatus();
        
        return true;
    }

    protected function checkAndUpdateOrderStatus(): void
    {
        $order = $this->order;
        
        if (!$order->isPickup()) {
            return;
        }
        
        $allGroups = $order->vendorGroups;
        
        // Check if all are ready for pickup
        if ($allGroups->every(fn($g) => in_array($g->pickup_status, ['ready_for_pickup', 'picked_up']))) {
            if ($order->status !== 'ready') {
                $order->markReady();
            }
        }
        
        // Check if all are picked up
        if ($allGroups->every(fn($g) => $g->pickup_status === 'picked_up')) {
            $order->markDelivered();
        }
    }

    public function getPickupLocationAttribute(): ?string
    {
        return $this->vendor?->full_address;
    }
}