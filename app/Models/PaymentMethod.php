<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PaymentMethod extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'instructions',
        'icon',
        'is_active',
        'is_default',
        'sort_order',
        'settings',
        'test_mode',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'test_mode' => 'boolean',
        'settings' => 'array',
    ];

    protected $hidden = [
        'settings', // Hide settings by default for security
    ];

    // Predefined payment method codes
    const CODE_COD = 'cod';
    const CODE_PAYME = 'payme';
    const CODE_CLICK = 'click';
    const CODE_UZUM = 'uzum';

    const ICONS = [
        'cod' => 'fa-money-bill-wave',
        'payme' => 'fa-credit-card',
        'click' => 'fa-mobile-alt',
        'uzum' => 'fa-wallet',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // Helpers
    public function getIconClassAttribute(): string
    {
        if ($this->icon) {
            return $this->icon;
        }
        return self::ICONS[$this->code] ?? 'fa-credit-card';
    }

    public function getSetting(string $key, $default = null)
    {
        return $this->settings[$key] ?? $default;
    }

    public function setSetting(string $key, $value): void
    {
        $settings = $this->settings ?? [];
        $settings[$key] = $value;
        $this->settings = $settings;
    }

    public function isCod(): bool
    {
        return $this->code === self::CODE_COD;
    }

    public function requiresOnlinePayment(): bool
    {
        return !$this->isCod();
    }

    public static function getDefault(): ?self
    {
        return self::where('is_default', true)->where('is_active', true)->first()
            ?? self::where('is_active', true)->orderBy('sort_order')->first();
    }
}