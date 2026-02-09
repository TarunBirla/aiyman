<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'code' => 'cod',
                'name' => 'Cash on Delivery',
                'description' => 'Pay with cash when your order is delivered',
                'instructions' => 'Please have the exact amount ready for the delivery person. Our courier will provide you with a receipt upon payment.',
                'icon' => 'fa-money-bill-wave',
                'is_active' => true,
                'is_default' => true,
                'sort_order' => 1,
                'settings' => null,
                'test_mode' => false,
            ],
            [
                'code' => 'payme',
                'name' => 'Payme',
                'description' => 'Pay securely using Payme',
                'instructions' => 'You will be redirected to Payme to complete your payment.',
                'icon' => 'fa-credit-card',
                'is_active' => false,
                'is_default' => false,
                'sort_order' => 2,
                'settings' => [
                    'merchant_id' => '',
                    'secret_key' => '',
                ],
                'test_mode' => true,
            ],
            [
                'code' => 'click',
                'name' => 'Click',
                'description' => 'Pay using Click mobile payment',
                'instructions' => 'You will be redirected to Click to complete your payment.',
                'icon' => 'fa-mobile-alt',
                'is_active' => false,
                'is_default' => false,
                'sort_order' => 3,
                'settings' => [
                    'merchant_id' => '',
                    'service_id' => '',
                    'secret_key' => '',
                ],
                'test_mode' => true,
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }
    }
}