<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class VendorDeliveryTimeSlot extends Model
{
    protected $fillable = [
        'vendor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'max_orders',
        'is_active',
    ];

    protected $casts = [
        'day_of_week' => 'integer',
        'max_orders' => 'integer',
        'is_active' => 'boolean',
    ];

    const DAYS = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    const DAYS_SHORT = [
        0 => 'Sun',
        1 => 'Mon',
        2 => 'Tue',
        3 => 'Wed',
        4 => 'Thu',
        5 => 'Fri',
        6 => 'Sat',
    ];

    // Relationships
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForDay($query, int $dayOfWeek)
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    public function scopeForVendor($query, int $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('day_of_week')->orderBy('start_time');
    }

    // Accessors
    public function getDayNameAttribute(): string
    {
        return self::DAYS[$this->day_of_week] ?? 'Unknown';
    }

    public function getDayShortNameAttribute(): string
    {
        return self::DAYS_SHORT[$this->day_of_week] ?? 'N/A';
    }

    public function getFormattedStartTimeAttribute(): string
    {
        return Carbon::parse($this->start_time)->format('g:i A');
    }

    public function getFormattedEndTimeAttribute(): string
    {
        return Carbon::parse($this->end_time)->format('g:i A');
    }

    public function getTimeRangeAttribute(): string
    {
        return $this->formatted_start_time . ' - ' . $this->formatted_end_time;
    }

    public function getDisplayLabelAttribute(): string
    {
        return $this->day_name . ': ' . $this->time_range;
    }

    // Helpers
    public function isAvailableForDate(Carbon $date): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($date->dayOfWeek !== $this->day_of_week) {
            return false;
        }

        // If max_orders is set, check if limit is reached
        if ($this->max_orders !== null) {
            $bookedCount = $this->getBookedCountForDate($date);
            if ($bookedCount >= $this->max_orders) {
                return false;
            }
        }

        return true;
    }

    public function getBookedCountForDate(Carbon $date): int
    {
        // This assumes you have a delivery_time_slot_id on orders
        // Modify according to your order structure
        return Order::where('vendor_id', $this->vendor_id)
            ->whereDate('delivery_date', $date)
            ->where('delivery_time_slot_id', $this->id)
            ->whereNotIn('status', ['cancelled'])
            ->count();
    }

    public function getRemainingCapacityForDate(Carbon $date): ?int
    {
        if ($this->max_orders === null) {
            return null; // Unlimited
        }

        return max(0, $this->max_orders - $this->getBookedCountForDate($date));
    }

    // Static helpers
    public static function getAvailableSlotsForVendor(int $vendorId, Carbon $date): \Illuminate\Database\Eloquent\Collection
    {
        return self::forVendor($vendorId)
            ->forDay($date->dayOfWeek)
            ->active()
            ->orderBy('start_time')
            ->get()
            ->filter(fn($slot) => $slot->isAvailableForDate($date));
    }

    public static function getSlotsGroupedByDay(int $vendorId): array
    {
        $slots = self::forVendor($vendorId)
            ->active()
            ->ordered()
            ->get();

        $grouped = [];
        foreach (self::DAYS as $dayNum => $dayName) {
            $grouped[$dayNum] = [
                'day' => $dayName,
                'slots' => $slots->where('day_of_week', $dayNum)->values(),
            ];
        }

        return $grouped;
    }

    // Validation helper
    public static function validateTimeRange(string $startTime, string $endTime): bool
    {
        $start = Carbon::parse($startTime);
        $end = Carbon::parse($endTime);

        return $end->gt($start);
    }

    public function overlapsWithExisting(): bool
    {
        return self::forVendor($this->vendor_id)
            ->forDay($this->day_of_week)
            ->where('id', '!=', $this->id ?? 0)
            ->where(function ($query) {
                $query->whereBetween('start_time', [$this->start_time, $this->end_time])
                    ->orWhereBetween('end_time', [$this->start_time, $this->end_time])
                    ->orWhere(function ($q) {
                        $q->where('start_time', '<=', $this->start_time)
                            ->where('end_time', '>=', $this->end_time);
                    });
            })
            ->exists();
    }
}
