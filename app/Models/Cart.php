<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    const STATUS_ACTIVE = 'active';
    const STATUS_CONVERTED = 'converted';
    const STATUS_ABANDONED = 'abandoned';

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForSession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });
    }

    // Computed Attributes
    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum('total_price');
    }

    public function getTotalItemsAttribute(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function getTotalUniqueItemsAttribute(): int
    {
        return $this->items->count();
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return number_format($this->subtotal, 0, '.', ' ') . ' UZS';
    }

    // Helper Methods
    public function isEmpty(): bool
    {
        return $this->items->isEmpty();
    }

    public function hasProduct(int $productId): bool
    {
        return $this->items()->where('product_id', $productId)->exists();
    }

    public function getItemByProduct(int $productId): ?CartItem
    {
        return $this->items()->where('product_id', $productId)->first();
    }

    public function markAsConverted(): void
    {
        $this->update(['status' => self::STATUS_CONVERTED]);
    }

    public function markAsAbandoned(): void
    {
        $this->update(['status' => self::STATUS_ABANDONED]);
    }
}
