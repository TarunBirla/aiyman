<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained()->nullOnDelete();

            // Ratings (1-5 scale)
            $table->unsignedTinyInteger('product_rating'); // Required - Public
            $table->unsignedTinyInteger('service_rating')->nullable(); // Optional - Internal
            $table->unsignedTinyInteger('delivery_rating')->nullable(); // Optional - Internal

            // Text content - Public
            $table->text('advantages')->nullable();
            $table->text('disadvantages')->nullable();
            $table->text('comment')->nullable();

            // Admin/Moderation
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable(); // Internal notes
            $table->text('rejection_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            // Verification
            $table->boolean('is_verified_purchase')->default(false);

            // Metadata
            $table->string('guest_name')->nullable(); // For admin-created reviews without user
            $table->string('guest_email')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['product_id', 'status']);
            $table->index(['user_id', 'product_id']);
            $table->index('status');
        });

        Schema::create('review_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->string('photo_path');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('review_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_photos');
        Schema::dropIfExists('reviews');
    }
};
