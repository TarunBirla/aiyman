<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use \App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DeliverySettingsController;
use App\Http\Controllers\Admin\ReviewController;
use \App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Vendor\Auth\LoginController as VendorLoginController;
use App\Http\Controllers\Vendor\Auth\RegisterController as VendorRegisterController;
use App\Http\Controllers\Vendor\Auth\ForgotPasswordController as VendorForgotPasswordController;
use App\Http\Controllers\Vendor\Auth\ResetPasswordController as VendorResetPasswordController;
use App\Http\Controllers\Vendor\DashboardController as VendorDashboardController;
use App\Http\Controllers\Vendor\ProfileController as VendorProfileController;
use App\Http\Controllers\Vendor\VendorProductController;
use App\Http\Controllers\Vendor\VendorOrderController;
use App\Http\Controllers\Vendor\ReportController as VendorReportController;
use App\Http\Controllers\Vendor\ReviewController as VendorReviewController;
use App\Http\Controllers\Vendor\VendorDeliveryTimeSlotController;
use App\Http\Controllers\User\AuthController as UserAuthController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController as UserProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProductReviewController as UserProductReviewController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\ReviewController as UserReviewController;
use App\Http\Controllers\User\WishlistController as UserWishlistController;
use App\Http\Controllers\User\AddressController as UserAddressController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\CheckoutController as UserCheckoutController;

// User Routes
Route::get('/', [HomeController::class, 'index'])->name('user.home');

// Products
Route::get('/products', [UserProductController::class, 'index'])->name('products.index');
Route::get('/product/{product:slug}', [UserProductController::class, 'show'])->name('product.show');
Route::get('/products/category/{category:slug}', [UserProductController::class, 'index'])->name('products.category');

// Product Reviews Page
Route::get('/products/{product:slug}/reviews', [UserProductReviewController::class, 'index'])
    ->name('products.reviews');

// Blog Routes
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
    Route::post('/{article}/like', [BlogController::class, 'like'])->name('like');
});

// Search
Route::get('/search', [SearchController::class, 'results'])->name('search.results');
Route::get('/api/search', [SearchController::class, 'search'])->name('api.search');

// User Auth Page (Guest only)
Route::get('/login', function () {
    return view('user.auth.login');
})->middleware('user.guest')->name('user.login');

// User Auth API Routes
Route::prefix('auth')->name('user.auth.')->group(function () {
    // Guest routes (for sending OTP)
    Route::middleware('user.guest')->group(function () {
        Route::post('/send-otp', [UserAuthController::class, 'sendOtp'])->name('send-otp');
        Route::post('/resend-otp', [UserAuthController::class, 'resendOtp'])->name('resend-otp');
        Route::post('/verify-otp', [UserAuthController::class, 'verifyOtp'])->name('verify-otp');
        Route::post('/register', [UserAuthController::class, 'register'])->name('register');
    });

    // Authenticated routes
    Route::middleware('user.auth')->group(function () {
        Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');
    });

    // Can be accessed by both
    Route::get('/user', [UserAuthController::class, 'user'])->name('user');
});

// User Dashboard
Route::middleware('user.auth')->prefix('dashboard')->name('user.dashboard.')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('index');

    // Profile
    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');

    // Reviews
    Route::get('/reviews', [UserReviewController::class, 'index'])->name('reviews');

    // Wishlist
    Route::prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/', [UserWishlistController::class, 'index'])->name('index');
        Route::post('/toggle', [UserWishlistController::class, 'toggle'])->name('toggle');
        Route::delete('/{product}', [UserWishlistController::class, 'remove'])->name('remove');
        Route::get('/count', [UserWishlistController::class, 'count'])->name('count');
        Route::get('/check/{product}', [UserWishlistController::class, 'check'])->name('check');
        Route::get('/compare', [UserWishlistController::class, 'compare'])->name('compare');
        Route::post('/compare/add', [UserWishlistController::class, 'addToCompare'])->name('compare.add');
        Route::post('/compare/remove', [UserWishlistController::class, 'removeFromCompare'])->name('compare.remove');
        Route::post('/compare/clear', [UserWishlistController::class, 'clearCompare'])->name('compare.clear');
        Route::get('/compare/search', [UserWishlistController::class, 'searchProducts'])
            ->name('compare.search');
    });

    // Address Management
    Route::prefix('addresses')->name('addresses.')->group(function () {
        Route::get('/', [UserAddressController::class, 'index'])->name('index');
        Route::post('/', [UserAddressController::class, 'store'])->name('store');
        Route::put('/{address}', [UserAddressController::class, 'update'])->name('update');
        Route::delete('/{address}', [UserAddressController::class, 'destroy'])->name('destroy');
        Route::patch('/{address}/default', [UserAddressController::class, 'setDefault'])->name('set-default');
    });

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [UserOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [UserOrderController::class, 'show'])->name('show');
        Route::post('/{order}/cancel', [UserOrderController::class, 'cancel'])->name('cancel');
        Route::post('/{order}/reorder', [UserOrderController::class, 'reorder'])->name('reorder');

        // Refund - separate page
        Route::get('/{order}/refund', [UserOrderController::class, 'refundForm'])->name('refund.form');
        Route::post('/{order}/refund', [UserOrderController::class, 'refundSubmit'])->name('refund.submit');

        // Review - separate page
        Route::get('/items/{orderItem}/review', [UserOrderController::class, 'reviewForm'])->name('item.review.form');
        Route::post('/items/{orderItem}/review', [UserOrderController::class, 'reviewSubmit'])->name('item.review.submit');
    });

    // Checkout Routes
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [UserCheckoutController::class, 'index'])->name('index');
        Route::post('/', [UserCheckoutController::class, 'store'])->name('store');
        Route::post('/apply-coupon', [UserCheckoutController::class, 'applyCoupon'])->name('apply-coupon');
        Route::post('/remove-coupon', [UserCheckoutController::class, 'removeCoupon'])->name('remove-coupon');
    });
});

// Cart Routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/contents', [CartController::class, 'index'])->name('index');
    Route::post('/contents', [CartController::class, 'store'])->name('store');
    Route::put('/contents/{cartItemId}', [CartController::class, 'update'])->name('update');
    Route::delete('/contents/{cartItemId}', [CartController::class, 'destroy'])->name('destroy');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
    Route::get('/validate', [CartController::class, 'validate'])->name('validate');
    Route::get('/count', [CartController::class, 'count'])->name('count');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Protected routes
    Route::middleware('admin.auth')->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');

        // Vendors
        Route::resource('vendors', VendorController::class);
        Route::patch('vendors/{vendor}/status', [VendorController::class, 'updateStatus'])->name('vendors.status');

        // User (Customer) Management
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        // User Addresses
        Route::post('users/{user}/addresses', [UserController::class, 'storeAddress'])
            ->name('users.addresses.store');
        Route::put('users/{user}/addresses/{address}', [UserController::class, 'updateAddress'])
            ->name('users.addresses.update');
        Route::delete('users/{user}/addresses/{address}', [UserController::class, 'destroyAddress'])
            ->name('users.addresses.destroy');
        Route::patch('users/{user}/addresses/{address}/set-default', [UserController::class, 'setDefaultAddress'])
            ->name('users.addresses.set-default');

        // Categories
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::patch('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])
            ->name('categories.toggle-status');
        Route::post('categories/reorder', [CategoryController::class, 'reorder'])
            ->name('categories.reorder');

        // Products
        Route::resource('products', ProductController::class);
        Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
            ->name('products.toggle-status');
        Route::post('products/{product}/images', [ProductController::class, 'uploadImages'])
            ->name('products.images.upload');
        Route::delete('products/{product}/images/{image}', [ProductController::class, 'deleteImage'])
            ->name('products.images.delete');
        Route::patch('products/{product}/images/{image}/thumbnail', [ProductController::class, 'setThumbnail'])
            ->name('products.images.thumbnail');
        Route::post('products/{product}/images/reorder', [ProductController::class, 'reorderImages'])
            ->name('products.images.reorder');
        Route::post('products/bulk-action', [ProductController::class, 'bulkAction'])
            ->name('products.bulk-action');

        // Coupons
        Route::resource('coupons', CouponController::class);
        Route::patch('coupons/{coupon}/toggle-status', [CouponController::class, 'toggleStatus'])
            ->name('coupons.toggle-status');
        Route::get('coupons-generate-code', [CouponController::class, 'generateCode'])
            ->name('coupons.generate-code');

        // Payment Methods
        Route::get('payment-methods', [PaymentMethodController::class, 'index'])
            ->name('payment-methods.index');
        Route::get('payment-methods/{paymentMethod}/edit', [PaymentMethodController::class, 'edit'])
            ->name('payment-methods.edit');
        Route::put('payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])
            ->name('payment-methods.update');
        Route::patch('payment-methods/{paymentMethod}/toggle-status', [PaymentMethodController::class, 'toggleStatus'])
            ->name('payment-methods.toggle-status');
        Route::patch('payment-methods/{paymentMethod}/set-default', [PaymentMethodController::class, 'setDefault'])
            ->name('payment-methods.set-default');
        Route::post('payment-methods/reorder', [PaymentMethodController::class, 'reorder'])
            ->name('payment-methods.reorder');

        // Orders
        Route::resource('orders', OrderController::class)->except(['destroy']);
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::patch('orders/{order}/payment-status', [OrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
        Route::patch('order-vendor-groups/{vendorGroup}/status', [OrderController::class, 'updateVendorStatus'])->name('orders.update-vendor-status');

        // Pickup management
        Route::patch('order-vendor-groups/{vendorGroup}/pickup-status', [OrderController::class, 'updatePickupStatus'])->name('orders.update-pickup-status');

        // Refunds
        Route::get('refunds', [OrderController::class, 'refunds'])->name('orders.refunds.index');
        Route::get('orders/{order}/refunds/create', [OrderController::class, 'createRefund'])->name('orders.refunds.create');
        Route::post('orders/{order}/refunds', [OrderController::class, 'storeRefund'])->name('orders.refunds.store');
        Route::get('refunds/{refund}', [OrderController::class, 'showRefund'])->name('orders.refunds.show');
        Route::post('refunds/{refund}/approve', [OrderController::class, 'approveRefund'])->name('orders.refunds.approve');
        Route::post('refunds/{refund}/reject', [OrderController::class, 'rejectRefund'])->name('orders.refunds.reject');
        Route::post('refunds/{refund}/complete', [OrderController::class, 'completeRefund'])->name('orders.refunds.complete');

        // Admin Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
            Route::get('/top-sellers', [ReportController::class, 'topSellers'])->name('top-sellers');
            Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
            Route::get('/vendors', [ReportController::class, 'vendors'])->name('vendors');
            Route::get('/refunds', [ReportController::class, 'refunds'])->name('refunds');
            Route::get('/reviews', [ReportController::class, 'reviews'])->name('reviews');
            Route::get('/wishlist', [ReportController::class, 'wishlist'])->name('wishlist');
            Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');
        });

        // Reviews
        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::get('/', [ReviewController::class, 'index'])->name('index');
            Route::get('/create', [ReviewController::class, 'create'])->name('create');
            Route::post('/', [ReviewController::class, 'store'])->name('store');
            Route::get('/{review}', [ReviewController::class, 'show'])->name('show');
            Route::get('/{review}/edit', [ReviewController::class, 'edit'])->name('edit');
            Route::put('/{review}', [ReviewController::class, 'update'])->name('update');
            Route::delete('/{review}', [ReviewController::class, 'destroy'])->name('destroy');
            Route::post('/{review}/approve', [ReviewController::class, 'approve'])->name('approve');
            Route::post('/{review}/reject', [ReviewController::class, 'reject'])->name('reject');
            Route::post('/bulk-action', [ReviewController::class, 'bulkAction'])->name('bulk-action');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('delivery', [DeliverySettingsController::class, 'index'])->name('delivery');
            Route::put('delivery', [DeliverySettingsController::class, 'update'])->name('delivery.update');
        });

        // Articles (Blog)
        Route::resource('articles', ArticleController::class);

        // AJAX endpoints
        Route::get('users/{user}/addresses', [OrderController::class, 'getUserAddresses'])->name('orders.user-addresses');
        Route::get('products/{product}/details', [OrderController::class, 'getProductDetails'])->name('orders.product-details');
        Route::post('orders/validate-coupon', [OrderController::class, 'validateCoupon'])->name('orders.validate-coupon');
    });
});

// Vendor Auth Routes (Guest)
Route::prefix('vendor')->name('vendor.')->middleware('vendor.guest')->group(function () {
    Route::get('/login', [VendorLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [VendorLoginController::class, 'login']);
    Route::get('/register', [VendorRegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [VendorRegisterController::class, 'register']);
    Route::get('/forgot-password', [VendorForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [VendorForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [VendorResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [VendorResetPasswordController::class, 'reset'])->name('password.update');
});

// Vendor Protected Routes
Route::prefix('vendor')->name('vendor.')->middleware('vendor')->group(function () {
    Route::post('/logout', [VendorLoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [VendorProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [VendorProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [VendorProfileController::class, 'updatePassword'])->name('profile.password');

    // Products
    Route::resource('products', VendorProductController::class);
    Route::patch('products/{product}/toggle-status', [VendorProductController::class, 'toggleStatus'])
        ->name('products.toggle-status');
    Route::post('products/{product}/images', [VendorProductController::class, 'uploadImages'])
        ->name('products.images.upload');
    Route::delete('products/{product}/images/{image}', [VendorProductController::class, 'deleteImage'])
        ->name('products.images.delete');
    Route::patch('products/{product}/images/{image}/thumbnail', [VendorProductController::class, 'setThumbnail'])
        ->name('products.images.thumbnail');
    Route::post('products/{product}/images/reorder', [VendorProductController::class, 'reorderImages'])
        ->name('products.images.reorder');
    Route::post('products/bulk-action', [VendorProductController::class, 'bulkAction'])
        ->name('products.bulk-action');

    // Orders
    Route::get('orders', [VendorOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [VendorOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [VendorOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('orders/{order}/pickup-status', [VendorOrderController::class, 'updatePickupStatus'])->name('orders.update-pickup-status');
    Route::patch('orders/{order}/tracking', [VendorOrderController::class, 'updateTracking'])->name('orders.update-tracking');
    Route::patch('orders/{order}/notes', [VendorOrderController::class, 'updateNotes'])->name('orders.update-notes');
    Route::post('orders/{order}/cancel', [VendorOrderController::class, 'cancel'])->name('orders.cancel');

    // Refunds
    Route::get('refunds', [VendorOrderController::class, 'refunds'])->name('orders.refunds.index');
    Route::get('orders/{order}/refunds/create', [VendorOrderController::class, 'createRefund'])->name('orders.refunds.create');
    Route::post('orders/{order}/refunds', [VendorOrderController::class, 'storeRefund'])->name('orders.refunds.store');
    Route::get('refunds/{refund}', [VendorOrderController::class, 'showRefund'])->name('orders.refunds.show');
    Route::post('refunds/{refund}/approve', [VendorOrderController::class, 'approveRefund'])->name('orders.refunds.approve');
    Route::post('refunds/{refund}/reject', [VendorOrderController::class, 'rejectRefund'])->name('orders.refunds.reject');
    Route::post('refunds/{refund}/complete', [VendorOrderController::class, 'completeRefund'])->name('orders.refunds.complete');

    // Vendor Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [VendorReportController::class, 'index'])->name('index');
        Route::get('/sales', [VendorReportController::class, 'sales'])->name('sales');
        Route::get('/top-sellers', [VendorReportController::class, 'topSellers'])->name('top-sellers');
        Route::get('/inventory', [VendorReportController::class, 'inventory'])->name('inventory');
        Route::get('/refunds', [VendorReportController::class, 'refunds'])->name('refunds');
        Route::get('/reviews', [VendorReportController::class, 'reviews'])->name('reviews');
        Route::get('/wishlist', [VendorReportController::class, 'wishlist'])->name('wishlist');
        Route::get('/export/{type}', [VendorReportController::class, 'export'])->name('export');
    });

    // Reviews
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', [VendorReviewController::class, 'index'])->name('index');
        Route::get('/{review}', [VendorReviewController::class, 'show'])->name('show');
        Route::post('/{review}/respond', [VendorReviewController::class, 'respond'])->name('respond');
        Route::put('/{review}/respond', [VendorReviewController::class, 'updateResponse'])->name('updateResponse');
        Route::delete('/{review}/respond', [VendorReviewController::class, 'deleteResponse'])->name('deleteResponse');
    });

    // Delivery Time Slots
    Route::prefix('delivery-slots')->name('delivery-slots.')->group(function () {
        Route::get('/', [VendorDeliveryTimeSlotController::class, 'index'])->name('index');
        Route::get('/create', [VendorDeliveryTimeSlotController::class, 'create'])->name('create');
        Route::post('/', [VendorDeliveryTimeSlotController::class, 'store'])->name('store');
        Route::get('/{deliverySlot}/edit', [VendorDeliveryTimeSlotController::class, 'edit'])->name('edit');
        Route::put('/{deliverySlot}', [VendorDeliveryTimeSlotController::class, 'update'])->name('update');
        Route::delete('/{deliverySlot}', [VendorDeliveryTimeSlotController::class, 'destroy'])->name('destroy');
        Route::patch('/{deliverySlot}/toggle-status', [VendorDeliveryTimeSlotController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/bulk', [VendorDeliveryTimeSlotController::class, 'bulkStore'])->name('bulk-store');
        Route::post('/copy-from-day', [VendorDeliveryTimeSlotController::class, 'copyFromDay'])->name('copy-from-day');
    });
});
