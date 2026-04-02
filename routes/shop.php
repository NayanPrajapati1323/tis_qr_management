<?php

use App\Http\Controllers\Admin\QrController;
use App\Http\Controllers\API\ChatController;
use App\Http\Controllers\Shop\Auth\LoginController;
use App\Http\Controllers\Shop\BannerController;
use App\Http\Controllers\Shop\BrandController;
use App\Http\Controllers\Shop\BulkProductExportController;
use App\Http\Controllers\Shop\BulkProductImportController;
use App\Http\Controllers\Shop\DashboardController;
use App\Http\Controllers\Shop\EmployeeController;
use App\Http\Controllers\Shop\FlashSaleController;
use App\Http\Controllers\Shop\GalleryController;
use App\Http\Controllers\Shop\NotificationController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\POSController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\ProfileController;
use App\Http\Controllers\Shop\SubscriptionController;
use App\Http\Controllers\Shop\VoucherController;
use App\Http\Controllers\Shop\WithdrawController;
use Illuminate\Support\Facades\Route;
use Twilio\Rest\Chat;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
*/

Route::name('shop.')->group(function () {

    Route::controller(OrderController::class)->group(function () {
        Route::get('/download-invoice/{id}', 'downloadInvoice')->name('download-invoice');
        Route::get('/payment-slip/{id}/download', 'paymentSlip')->name('payment-slip');
    });

    // Login
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'index')->name('login')->middleware('guest');
        Route::post('/login', 'login')->name('login.submit')->middleware('throttle:5,5');
        Route::post('/otp/verify', 'verifyOtp')->name('otp.verify')->middleware('throttle:5,5');
        Route::get(('/register'), 'create')->name('register')->middleware('throttle:5,5');
        Route::post(('/register'), 'store')->name('register.submit');
    });

    Route::middleware(['authShop'])->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

        // Subscription
        Route::controller(SubscriptionController::class)->group(function () {
            Route::get('/subscription', 'index')->name('subscription.index');
            Route::post('/subscription/purchase', 'purchase')->name('subscription.purchase');
        });
        // Orders
        Route::controller(OrderController::class)->group(function () {
            Route::get('/orders/{status?}', 'index')->name('order.index');
            Route::get('/orders/{order}/show', 'show')->name('order.show');
            Route::get('/orders/{order}/status-change', 'statusChange')->name('order.status.change');
            Route::get('/orders/{order}/payment-status-toggle', 'paymentStatusToggle')->name('order.payment.status.toggle');
        });

        // Products
        Route::controller(ProductController::class)->group(function () {
            Route::get('/products', 'index')->name('product.index');
            Route::get('/product/create', 'create')->name('product.create');
            Route::post('/product/store', 'store')->name('product.store');
            Route::get('/product/{product}/edit', 'edit')->name('product.edit');
            Route::put('/product/{product}/update', 'update')->name('product.update');
            Route::get('/product/{product}/show', 'show')->name('product.show');
            Route::get('/product/{product}/toggle', 'statusToggle')->name('product.toggle');
            Route::get('/product/{product}/destroy', 'destroy')->name('product.destroy');
            Route::get('/product/thumbnail/{productThumbnail}/delete', 'thumbnailDestroy')->name('product.remove.thumbnail');
            Route::get('/product/{product}/generate-barcode', 'generateBarcode')->name('product.barcode');
            Route::get('/products/trashed', 'onlyTrashedProduct')->name('product.trashedList');
            Route::get('/product/{id}/restore', 'restore')->name('product.restore');
            Route::post('/generate-ai-data', 'generateAIData')->name('product.generate.AI.data');
        });

        Route::controller(QrController::class)->group(function () {
            Route::get('/qrs', 'index')->name('qr.index');
            Route::get('/qr/create', 'create')->name('qr.create');
            Route::post('/qr/store', 'store')->name('qr.store');
            Route::get('/qr/{qr}/edit', 'edit')->name('qr.edit');
            Route::put('/qr/{qr}/update', 'update')->name('qr.update');
            Route::get('/qr/{qr}/show', 'show')->name('qr.show');
            Route::get('/qr/{qr}/toggle', 'statusToggle')->name('qr.toggle');
            Route::get('/qr/{qr}/destroy', 'destroy')->name('qr.destroy');
            Route::get('/qr/thumbnail/{productThumbnail}/delete', 'thumbnailDestroy')->name('qr.remove.thumbnail');
            Route::get('/qrs/trashed', 'onlyTrashedProduct')->name('qr.trashedList');
            Route::get('/qr/{id}/restore', 'restore')->name('qr.restore');
            Route::post('/generate-ai-data', 'generateAIData')->name('qr.generate.AI.data');
        });

        // profile
        Route::controller(ProfileController::class)->group(function () {
            Route::get('/profile', 'index')->name('profile.index');
            Route::get('/profile/edit', 'edit')->name('profile.edit');
            Route::put('/profile/update', 'update')->name('profile.update');
            Route::get('/profile/change-password', 'changePassword')->name('profile.change-password');
            Route::put('/profile/change-password/update', 'updatePassword')->name('profile.change-password.update');
        });

        // Logout
        Route::controller(LoginController::class)->group(function () {
            Route::post('/logout', 'logout')->name('logout');
        });

        // notification
        Route::controller(NotificationController::class)->group(function () {
            Route::get('/new-notifications', 'index')->name('dashboard.notification');
            Route::get('/notifications', 'show')->name('notification.show');
            Route::get('/notification/{notification}/read', 'markAsRead')->name('notification.read');
            Route::get('/notification/{notification}/destroy', 'destroy')->name('notification.destroy');
            Route::get('/notification/read-all', 'markAllAsRead')->name('notification.readAll');
        });

        // employee management route
        Route::controller(EmployeeController::class)->group(function () {
            Route::get('/employees', 'index')->name('employee.index');
            Route::get('/employee/create', 'create')->name('employee.create');
            Route::post('/employee/store', 'store')->name('employee.store');
            Route::put('/employee/{user}/update', 'update')->name('employee.update');
            Route::get('/employee/{user}/destroy', 'destroy')->name('employee.destroy');
            Route::post('employee/{user}/reset-password', 'resetPassword')->name('employee.reset-password');
            Route::get('/employee/{user}/permission', 'permission')->name('employee.permission');
            Route::post('/employee/{user}/permission', 'updatePermission')->name('employee.permission.update');
        });
    });
});
