<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::orderBy('sort_order')->get();
        
        return view('admin.payment-methods.index', compact('paymentMethods'));
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('admin.payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'instructions' => 'nullable|string',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'test_mode' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_default'] = $request->boolean('is_default');
        $validated['test_mode'] = $request->boolean('test_mode');

        // Handle settings based on payment method type
        if ($paymentMethod->code !== 'cod') {
            $settings = $paymentMethod->settings ?? [];
            
            foreach ($request->input('settings', []) as $key => $value) {
                if ($value !== null && $value !== '') {
                    $settings[$key] = $value;
                }
            }
            
            $validated['settings'] = $settings;
        }

        // If setting as default, remove default from others
        if ($validated['is_default']) {
            PaymentMethod::where('id', '!=', $paymentMethod->id)->update(['is_default' => false]);
        }

        $paymentMethod->update($validated);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Payment method updated successfully.');
    }

    public function toggleStatus(PaymentMethod $paymentMethod)
    {
        // Don't allow deactivating if it's the only active method
        if ($paymentMethod->is_active) {
            $activeCount = PaymentMethod::where('is_active', true)->count();
            if ($activeCount <= 1) {
                return back()->with('error', 'You must have at least one active payment method.');
            }
        }

        $paymentMethod->update(['is_active' => !$paymentMethod->is_active]);

        // If this was default and now inactive, set another as default
        if (!$paymentMethod->is_active && $paymentMethod->is_default) {
            $paymentMethod->update(['is_default' => false]);
            PaymentMethod::where('is_active', true)->first()?->update(['is_default' => true]);
        }

        return back()->with('success', 'Payment method status updated.');
    }

    public function setDefault(PaymentMethod $paymentMethod)
    {
        if (!$paymentMethod->is_active) {
            return back()->with('error', 'Cannot set inactive payment method as default.');
        }

        PaymentMethod::where('is_default', true)->update(['is_default' => false]);
        $paymentMethod->update(['is_default' => true]);

        return back()->with('success', 'Default payment method updated.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'methods' => 'required|array',
            'methods.*' => 'exists:payment_methods,id',
        ]);

        foreach ($request->methods as $index => $id) {
            PaymentMethod::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}