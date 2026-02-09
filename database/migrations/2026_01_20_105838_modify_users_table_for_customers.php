<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the name column and add full_name
            $table->dropColumn('name');
            $table->string('full_name')->after('id');
            $table->string('phone', 20)->unique()->after('full_name');
            
            // Make email nullable
            $table->string('email')->nullable()->change();
            
            // Add status
            $table->boolean('is_active')->default(true)->after('remember_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['full_name', 'phone', 'is_active']);
            $table->string('name')->after('id');
            $table->string('email')->nullable(false)->change();
        });
    }
};