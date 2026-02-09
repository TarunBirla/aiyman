<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->string('refund_number', 32)->unique();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Refund Type
            $table->enum('type', ['full', 'partial'])->default('partial');
            
            // Amounts
            $table->decimal('amount', 12, 2);
            
            // Status
            $table->enum('status', [
                'pending',
                'approved',
                'processing',
                'completed',
                'rejected'
            ])->default('pending');
            
            // Reason and Notes
            $table->enum('reason', [
                'damaged_product',
                'wrong_product',
                'product_not_as_described',
                'late_delivery',
                'order_cancelled',
                'customer_request',
                'other'
            ]);
            $table->text('reason_details')->nullable();
            $table->text('admin_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Processing
            $table->foreignId('processed_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            // Payment refund reference
            $table->string('refund_reference')->nullable();
            $table->enum('refund_method', ['original_payment', 'store_credit', 'bank_transfer'])->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['order_id']);
            $table->index(['user_id', 'status']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};