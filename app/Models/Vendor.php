<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Vendor extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $guard = 'vendor';

    protected $fillable = [
        'user_id',
        'business_name',
        'slug',
        'description',
        'logo',
        'banner',
        'email',
        'password',
        'phone',
        'website',
        'address',
        'city',
        'province',
        'postal_code',
        'business_permit',
        'dti_registration',
        'fda_license',
        'status',
        'rejection_reason',
        'approved_at',
        'commission_rate',
        'is_featured',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_featured' => 'boolean',
        'commission_rate' => 'decimal:2',
        'password' => 'hashed',
    ];

    // Auto-generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($vendor) {
            if (empty($vendor->slug)) {
                $slug = Str::slug($vendor->business_name);
                $count = static::where('slug', 'like', $slug . '%')->count();
                $vendor->slug = $count ? "{$slug}-{$count}" : $slug;
            }
        });

        static::saved(fn() => Cache::forget('menu_vendors'));
        static::deleted(fn() => Cache::forget('menu_vendors'));
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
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

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'approved');
    }

    // Helpers
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function canAccessDashboard(): bool
    {
        return in_array($this->status, ['approved', 'pending']);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Pending</span>',
            'approved' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Approved</span>',
            'rejected' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Rejected</span>',
            'suspended' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">Suspended</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">Unknown</span>',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            'suspended' => 'gray',
            default => 'gray',
        };
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->logo
            ? asset('storage/' . $this->logo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->business_name) . '&background=059669&color=fff';
    }

    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->province,
            $this->postal_code,
        ]);

        return implode(', ', $parts);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderVendorGroups(): HasMany
    {
        return $this->hasMany(OrderVendorGroup::class);
    }

    public function reviews()
    {
        return Review::forVendor($this->id);
    }

    public function getAverageRatingAttribute(): ?float
    {
        $avg = Review::approved()
            ->forVendor($this->id)
            ->avg('product_rating');

        return $avg ? round($avg, 1) : null;
    }

    public function getReviewCountAttribute(): int
    {
        return Review::approved()
            ->forVendor($this->id)
            ->count();
    }

    public function deliveryTimeSlots(): HasMany
    {
        return $this->hasMany(VendorDeliveryTimeSlot::class);
    }

    public function activeDeliveryTimeSlots(): HasMany
    {
        return $this->hasMany(VendorDeliveryTimeSlot::class)->where('is_active', true);
    }

    public function getDeliverySlotsByDayAttribute(): array
    {
        return VendorDeliveryTimeSlot::getSlotsGroupedByDay($this->id);
    }

    public function hasDeliverySlots(): bool
    {
        return $this->activeDeliveryTimeSlots()->exists();
    }

    public function scopeForVendor(Builder $query, int $vendorId): Builder
    {
        return $query->whereHas('product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        });
    }
}
