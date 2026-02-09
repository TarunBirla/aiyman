<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, boolean, integer, decimal, json
            $table->string('group')->default('general'); // general, delivery, payment, etc.
            $table->timestamps();
        });

        // Seed default delivery settings
        $this->seedDeliverySettings();
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }

    private function seedDeliverySettings(): void
    {
        $settings = [
            [
                'key' => 'delivery_fee',
                'value' => '15000', // 15,000 UZS
                'type' => 'integer',
                'group' => 'delivery',
            ],
            [
                'key' => 'free_delivery_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'delivery',
            ],
            [
                'key' => 'free_delivery_threshold',
                'value' => '200000', // 200,000 UZS
                'type' => 'integer',
                'group' => 'delivery',
            ],
            [
                'key' => 'delivery_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'delivery',
            ],
            [
                'key' => 'pickup_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'delivery',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->insert(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
};
