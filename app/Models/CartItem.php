<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'metadata',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'metadata' => 'array',
    ];

    // Relationships
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    // Computed Attributes
    public function getFormattedUnitPriceAttribute(): string
    {
        return number_format($this->unit_price, 0, '.', ' ') . ' UZS';
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return number_format($this->total_price, 0, '.', ' ') . ' UZS';
    }

    // Helper Methods
    public function setQuantity(int $quantity): void
    {
        $this->quantity = max(1, $quantity);
        $this->total_price = $this->unit_price * $this->quantity;
        $this->save();
    }

    public function incrementQuantity(int $amount = 1): void
    {
        $this->setQuantity($this->quantity + $amount);
    }

    public function decrementQuantity(int $amount = 1): void
    {
        $this->setQuantity($this->quantity - $amount);
    }

    public function syncPrice(): void
    {
        $currentPrice = $this->product->current_price;
        $this->unit_price = $currentPrice;
        $this->total_price = $currentPrice * $this->quantity;
        $this->save();
    }

    public function hasPriceChanged(): bool
    {
        if (!$this->product) {
            return false;
        }
        return abs((float) $this->unit_price - (float) $this->product->current_price) > 0.01;
    }

    public function isProductAvailable(): bool
    {
        return $this->product
            && $this->product->status === 'active'
            && !$this->product->isExpired()
            && !$this->product->trashed();
    }

    public function hasStockIssue(): bool
    {
        if (!$this->product) {
            return true;
        }
        return $this->quantity > $this->product->quantity;
    }
}
