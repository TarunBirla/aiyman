<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            
            // Basic Info
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique()->nullable();
            $table->text('short_description')->nullable();
            
            // Pricing
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->timestamp('sale_starts_at')->nullable();
            $table->timestamp('sale_ends_at')->nullable();
            
            // Stock
            $table->integer('quantity')->default(0);
            $table->integer('low_stock_threshold')->default(10);
            
            // Medicine-specific
            $table->date('expiry_date')->nullable();
            $table->string('dosage')->nullable();
            $table->string('dosage_form')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('brand')->nullable();
            $table->boolean('requires_prescription')->default(false);
            $table->text('ingredients')->nullable();
            $table->text('warnings')->nullable();
            $table->text('storage_instructions')->nullable();
            
            // Status
            $table->enum('status', ['draft', 'pending', 'active', 'inactive'])->default('draft');
            $table->boolean('is_featured')->default(false);
            
            $table->timestamps();
            $table->softDeletes();

            $table->index(['vendor_id', 'status']);
            $table->index(['category_id', 'status']);
            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};