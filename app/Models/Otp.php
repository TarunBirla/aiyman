<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Otp extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone',
        'otp',
        'purpose',
        'expires_at',
        'is_used',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_used' => 'boolean',
        ];
    }

    /**
     * Scopes
     */
    public function scopeValid($query)
    {
        return $query->where('is_used', false)
            ->where('expires_at', '>', now());
    }

    public function scopeForPhone($query, string $phone)
    {
        return $query->where('phone', $phone);
    }

    /**
     * Check if OTP is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Mark OTP as used
     */
    public function markAsUsed(): void
    {
        $this->update(['is_used' => true]);
    }

    /**
     * Generate OTP for a phone number
     * TODO: Replace hardcoded OTP with random generation when SMS integration is ready
     */
    public static function generate(string $phone, string $purpose = 'login'): self
    {
        // Invalidate any existing OTPs for this phone
        static::where('phone', $phone)
            ->where('is_used', false)
            ->update(['is_used' => true]);

        // For development, use hardcoded OTP: 12345
        // TODO: Replace with random OTP when SMS is integrated
        // $otp = str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        $otp = '12345';

        return static::create([
            'phone' => $phone,
            'otp' => $otp,
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(5),
        ]);
    }

    /**
     * Verify OTP
     */
    public static function verify(string $phone, string $otp): ?self
    {
        $otpRecord = static::where('phone', $phone)
            ->where('otp', $otp)
            ->valid()
            ->latest()
            ->first();

        return $otpRecord;
    }
}
