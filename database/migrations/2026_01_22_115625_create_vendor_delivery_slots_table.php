<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_delivery_time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('day_of_week'); // 0 = Sunday, 1 = Monday, ..., 6 = Saturday
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('max_orders')->nullable(); // Optional: limit orders per slot
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Prevent duplicate slots for same vendor, day, and time range
            $table->unique(['vendor_id', 'day_of_week', 'start_time', 'end_time'], 'unique_vendor_time_slot');

            // Index for quick lookups
            $table->index(['vendor_id', 'day_of_week', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_delivery_time_slots');
    }
};
