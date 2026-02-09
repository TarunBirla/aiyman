<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->string('processed_by_type')->nullable()->after('processed_by'); // 'admin' or 'vendor'
            $table->foreignId('vendor_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->text('vendor_notes')->nullable()->after('admin_notes');
        });
    }

    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);
            $table->dropColumn(['processed_by_type', 'vendor_id', 'vendor_notes']);
        });
    }
};