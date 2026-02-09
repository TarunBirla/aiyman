<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'price',
        'sale_price',
        'sale_starts_at',
        'sale_ends_at',
        'quantity',
        'low_stock_threshold',
        'expiry_date',
        'dosage',
        'dosage_form',
        'manufacturer',
        'brand',
        'requires_prescription',
        'ingredients',
        'warnings',
        'storage_instructions',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'sale_starts_at' => 'datetime',
        'sale_ends_at' => 'datetime',
        'expiry_date' => 'date',
        'requires_prescription' => 'boolean',
        'is_featured' => 'boolean',
    ];

    const DOSAGE_FORMS = [
        'tablet' => 'Tablet',
        'capsule' => 'Capsule',
        'syrup' => 'Syrup',
        'injection' => 'Injection',
        'cream' => 'Cream/Ointment',
        'drops' => 'Drops',
        'powder' => 'Powder',
        'inhaler' => 'Inhaler',
        'patch' => 'Patch',
        'suppository' => 'Suppository',
        'other' => 'Other',
    ];

    const STATUSES = [
        'draft' => 'Draft',
        'pending' => 'Pending Review',
        'active' => 'Active',
        'inactive' => 'Inactive',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::random(5);
            }
            if (empty($product->sku)) {
                $product->sku = 'MED-' . strtoupper(Str::random(8));
            }
        });

        static::saved(function () {
            Cache::forget('menu_products');
            Cache::forget('menu_sale_products');
        });

        static::deleted(function () {
            Cache::forget('menu_products');
            Cache::forget('menu_sale_products');
        });
    }

    // Relationships
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function thumbnail(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_thumbnail', true);
    }

    public function descriptions(): HasMany
    {
        return $this->hasMany(ProductDescription::class)->orderBy('sort_order');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= low_stock_threshold')->where('quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', '<=', 0);
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays($days)]);
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now());
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helpers
    public function getCurrentPriceAttribute(): float
    {
        if ($this->isOnSale()) {
            return $this->sale_price;
        }
        return $this->price;
    }

    public function isOnSale(): bool
    {
        if (!$this->sale_price) {
            return false;
        }

        $now = now();

        if ($this->sale_starts_at && $now < $this->sale_starts_at) {
            return false;
        }

        if ($this->sale_ends_at && $now > $this->sale_ends_at) {
            return false;
        }

        return true;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if (!$this->isOnSale()) {
            return null;
        }

        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        $thumb = $this->thumbnail ?? $this->images->first();
        return $thumb ? asset('storage/' . $thumb->image_path) : null;
    }

    public function isLowStock(): bool
    {
        return $this->quantity > 0 && $this->quantity <= $this->low_stock_threshold;
    }

    public function isOutOfStock(): bool
    {
        return $this->quantity <= 0;
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date < now();
    }

    public function isExpiringSoon($days = 30): bool
    {
        return $this->expiry_date &&
            $this->expiry_date >= now() &&
            $this->expiry_date <= now()->addDays($days);
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->isOutOfStock()) {
            return 'out_of_stock';
        }
        if ($this->isLowStock()) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    public function getExpiryStatusAttribute(): ?string
    {
        if (!$this->expiry_date) {
            return null;
        }
        if ($this->isExpired()) {
            return 'expired';
        }
        if ($this->isExpiringSoon()) {
            return 'expiring_soon';
        }
        return 'valid';
    }
    // Add this relationship
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function getAverageRatingAttribute(): ?float
    {
        return Review::getProductAverageRating($this->id);
    }

    public function getReviewCountAttribute(): int
    {
        return $this->approvedReviews()->count();
    }

    public function getRatingBreakdownAttribute(): array
    {
        return Review::getProductRatingBreakdown($this->id);
    }

    public function scopeOnSale($query)
    {
        return $query->whereNotNull('sale_price')
            ->where(function ($q) {
                $q->whereNull('sale_starts_at')
                    ->orWhere('sale_starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('sale_ends_at')
                    ->orWhere('sale_ends_at', '>=', now());
            });
    }

    public function scopeWithReviewStats($query)
    {
        return $query->withCount(['approvedReviews as review_count'])
            ->withAvg('approvedReviews as average_rating', 'product_rating');
    }
}
