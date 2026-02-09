<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ReviewPhoto extends Model
{
    protected $fillable = [
        'review_id',
        'photo_path',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    // ========================================
    // HELPERS
    // ========================================

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->photo_path);
    }

    public function deletePhoto(): bool
    {
        if ($this->photo_path && Storage::disk('public')->exists($this->photo_path)) {
            Storage::disk('public')->delete($this->photo_path);
        }

        return $this->delete();
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($photo) {
            if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                Storage::disk('public')->delete($photo->photo_path);
            }
        });
    }
}
