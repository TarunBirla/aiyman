<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            // Drop the foreign key constraint on processed_by
            $table->dropForeign(['processed_by']);
        });
    }

    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            // Re-add the foreign key if rolling back
            $table->foreign('processed_by')->references('id')->on('admins')->nullOnDelete();
        });
    }
};
