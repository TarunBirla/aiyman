<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class DeliverySettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'delivery_enabled' => Setting::get('delivery_enabled', true),
            'pickup_enabled' => Setting::get('pickup_enabled', true),
            'delivery_fee' => Setting::get('delivery_fee', 15000),
            'free_delivery_enabled' => Setting::get('free_delivery_enabled', false),
            'free_delivery_threshold' => Setting::get('free_delivery_threshold', 200000),
        ];

        return view('admin.settings.delivery', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'delivery_enabled' => 'boolean',
            'pickup_enabled' => 'boolean',
            'delivery_fee' => 'required|numeric|min:0|max:99999999',
            'free_delivery_enabled' => 'boolean',
            'free_delivery_threshold' => 'required_if:free_delivery_enabled,1|nullable|numeric|min:0|max:999999999',
        ]);

        Setting::set('delivery_enabled', $request->boolean('delivery_enabled') ? '1' : '0', 'boolean', 'delivery');
        Setting::set('pickup_enabled', $request->boolean('pickup_enabled') ? '1' : '0', 'boolean', 'delivery');
        Setting::set('delivery_fee', (int) $validated['delivery_fee'], 'integer', 'delivery');
        Setting::set('free_delivery_enabled', $request->boolean('free_delivery_enabled') ? '1' : '0', 'boolean', 'delivery');
        Setting::set('free_delivery_threshold', (int) ($validated['free_delivery_threshold'] ?? 0), 'integer', 'delivery');

        return redirect()->route('admin.settings.delivery')
            ->with('success', 'Delivery settings updated successfully.');
    }
}
