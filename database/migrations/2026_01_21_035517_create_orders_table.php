<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 32)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('delivery_address_id')->nullable()->constrained('delivery_addresses')->nullOnDelete();
            
            // Order Type
            $table->enum('type', ['delivery', 'pickup'])->default('delivery');
            
            // Amounts
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
            $table->string('coupon_code', 32)->nullable();
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            
            // Payment
            $table->foreignId('payment_method_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payment_method_code', 32)->nullable();
            $table->enum('payment_status', [
                'pending',
                'paid', 
                'failed',
                'refunded',
                'partially_refunded'
            ])->default('pending');
            $table->string('payment_reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            
            // Order Status
            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'ready',
                'out_for_delivery',
                'delivered',
                'completed',
                'cancelled'
            ])->default('pending');
            
            // Notes
            $table->text('customer_notes')->nullable();
            $table->text('admin_notes')->nullable();
            
            // Timestamps for tracking
            $table->timestamp('placed_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('processing_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->enum('cancelled_by_type', ['admin', 'user', 'system'])->nullable();
            $table->unsignedBigInteger('cancelled_by_id')->nullable();
            
            // Created by (for admin-created orders)
            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['user_id', 'status']);
            $table->index(['status', 'created_at']);
            $table->index(['payment_status']);
            $table->index(['type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};