<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Get current cart
     */
    public function index(): JsonResponse
    {
        try {
            $cart = $this->cartService->getCartData();

            return response()->json([
                'success' => true,
                'data' => $cart,
            ]);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve cart');
        }
    }

    /**
     * Add item to cart
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|min:1',
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $this->cartService->addItem(
                productId: (int) $request->input('product_id'),
                quantity: (int) ($request->input('quantity', 1)),
                metadata: $request->input('metadata', [])
            );

            $statusCode = $result['success'] ? 200 : 400;

            return response()->json($result, $statusCode);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to add item to cart');
        }
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, int $cartItemId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid quantity.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $this->cartService->updateQuantity(
                cartItemId: $cartItemId,
                quantity: (int) $request->input('quantity')
            );

            $statusCode = $result['success'] ? 200 : 400;

            return response()->json($result, $statusCode);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to update cart item');
        }
    }

    /**
     * Remove item from cart
     */
    public function destroy(int $cartItemId): JsonResponse
    {
        try {
            $result = $this->cartService->removeItem($cartItemId);

            $statusCode = $result['success'] ? 200 : 400;

            return response()->json($result, $statusCode);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to remove item');
        }
    }

    /**
     * Clear entire cart
     */
    public function clear(): JsonResponse
    {
        try {
            $result = $this->cartService->clearCart();

            return response()->json($result);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to clear cart');
        }
    }

    /**
     * Validate cart for checkout
     */
    public function validate(): JsonResponse
    {
        try {
            $result = $this->cartService->validateForCheckout();

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to validate cart');
        }
    }

    /**
     * Get cart count (for badge updates)
     */
    public function count(): JsonResponse
    {
        try {
            $cart = $this->cartService->getCartData();

            return response()->json([
                'success' => true,
                'count' => $cart['total_items'],
                'unique_count' => $cart['total_unique_items'],
                'formatted_total' => $cart['formatted_total'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'count' => 0,
                'unique_count' => 0,
                'formatted_total' => '0 UZS',
            ]);
        }
    }

    /**
     * Handle exceptions
     */
    protected function handleException(\Exception $e, string $defaultMessage): JsonResponse
    {
        Log::error($defaultMessage, [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => config('app.debug') ? $e->getMessage() : $defaultMessage,
            'error_code' => 'SERVER_ERROR',
        ], 500);
    }
}
