<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_vendor_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            
            // Subtotal for this vendor's items
            $table->decimal('subtotal', 12, 2);
            
            // Group Status
            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'ready',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('pending');
            
            // Pickup specific fields
            $table->enum('pickup_status', [
                'pending',
                'ready_for_pickup',
                'picked_up'
            ])->nullable();
            $table->string('pickup_code', 8)->nullable(); // Unique code for verification
            $table->timestamp('ready_for_pickup_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            
            // Delivery tracking
            $table->string('tracking_number')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            
            $table->text('vendor_notes')->nullable();
            $table->timestamps();
            
            $table->unique(['order_id', 'vendor_id']);
            $table->index(['vendor_id', 'status']);
            $table->index(['pickup_status']);
            $table->index(['pickup_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_vendor_groups');
    }
};