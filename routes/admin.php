<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\OrderController;

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\VatTaxController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReviewsController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CurrencyController;

use App\Http\Controllers\Admin\FirebaseController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\WithdrawController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\SocialAuthController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\ThemeColorController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PusherConfigController;
use App\Http\Controllers\Admin\VerifyManageController;
use App\Http\Controllers\Admin\WhatsAppChatController;
use App\Http\Controllers\Admin\BusinessSetupController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\DeliveryChargeController;
use App\Http\Controllers\Admin\EmployeeManageController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\GeneraleSettingController;
use App\Http\Controllers\Admin\GoogleReCaptchaController;
use App\Http\Controllers\Admin\SMSGatewaySetupController;
use App\Http\Controllers\Admin\TicketIssueTypeController;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\CategoryAttributeController;
use App\Http\Controllers\Admin\MailConfigurationController;
use App\Http\Controllers\Admin\CustomerNotificationController;

use App\Http\Controllers\Admin\QrController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\CompanyController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
*/

Route::name('admin.')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'index')->name('login')->middleware('guest');
        Route::post('/login', 'login')->name('login.submit')->middleware(['guest']);
        Route::post('/otp/verify', 'verifyOtp')->name('otp.verify')->middleware(['guest']);
        Route::post('/otp/resend', 'resendOtp')->name('otp.resend')->middleware(['guest']);

        // Forgot Password
        Route::post('/login/forgot-password/otp', 'sendPasswordOtp')->name('password.otp.send');
        Route::post('/login/forgot-password/verify', 'verifyPasswordOtp')->name('password.otp.verify');
        Route::post('/login/reset-password', 'resetPassword')->name('password.reset.submit');
    });

    Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['auth']], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });


    Route::middleware(['auth'])->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::post('/statistics', [DashboardController::class, 'orderStatistics'])->name('dashboard.statistics');

        // banner
        Route::controller(BannerController::class)->group(function () {
            Route::get('/promotional-banners', 'index')->name('banner.index');
            Route::get('/promotional-banner/create', 'create')->name('banner.create');
            Route::post('/promotional-banner/store', 'store')->name('banner.store');
            Route::get('/promotional-banner/{banner}/edit', 'edit')->name('banner.edit');
            Route::put('/promotional-banner/{banner}/update', 'update')->name('banner.update');
            Route::get('/promotional-banner/{banner}/toggle', 'statusToggle')->name('banner.toggle');
            Route::get('/promotional-banner/{banner}/destroy', 'destroy')->name('banner.destroy');
        });

        // ads routes
        Route::controller(AdController::class)->group(function () {
            Route::get('/ads', 'index')->name('ad.index');
            Route::get('/ads/create', 'create')->name('ad.create');
            Route::post('/ads/store', 'store')->name('ad.store');
            Route::get('/ads/{ad}/edit', 'edit')->name('ad.edit');
            Route::put('/ads/{ad}/update', 'update')->name('ad.update');
            Route::get('/ads/{ad}/toggle', 'statusToggle')->name('ad.toggle');
            Route::get('/ads/{ad}/destroy', 'destroy')->name('ad.destroy');
        });



        // Subscription plans
        Route::controller(SubscriptionPlanController::class)->group(function () {
            Route::get('/subscription-plans', 'index')->name('subscription-plan.index');
            Route::get('/subscription-plans/create', 'create')->name('subscription-plan.create');
            Route::post('/subscription-plans/store', 'store')->name('subscription-plan.store');
            Route::get('/subscription-plans/{subscriptionPlan}/edit', 'edit')->name('subscription-plan.edit');
            Route::put('/subscription-plans/{subscriptionPlan}/update', 'update')->name('subscription-plan.update');
            Route::get('/subscription-plans/{subscriptionPlan}/toggle', 'statusToggle')->name('subscription-plan.toggle');
            Route::delete('/subscription-plans/{subscriptionPlan}/destroy', 'destroy')->name('subscription-plan.destroy');
        });

        // Orders
        Route::controller(OrderController::class)->group(function () {
            Route::get('/orders/{status?}', 'index')->name('order.index');
            Route::get('/orders/{order}/show', 'show')->name('order.show');
            Route::get('/orders/{order}/status-change', 'statusChange')->name('order.status.change');
            Route::get('/orders/{order}/payment-status-toggle', 'paymentStatusToggle')->name('order.payment.status.toggle');
        });

        // Categories
        Route::controller(CategoryController::class)->group(function () {
            Route::get('/categories', 'index')->name('category.index');
            Route::post('/category/store', 'store')->name('category.store');
            Route::get('/category/show', 'show')->name('category.show');
            Route::post('/category/{category}/update', 'update')->name('category.update');
            Route::delete('/category/{category}/destroy', 'destroy')->name('category.destroy');
            Route::get('/category/{category}/toggle', 'statusToggle')->name('category.toggle');
            Route::get('/category/menu-update', 'menuUpdate')->name('category.menu.update');
        });


        // Category Attribute
        Route::controller(CategoryAttributeController::class)->prefix('category-attributes')->group(function () {
            Route::get('/', 'index')->name('categoryAttribute.index');
            Route::post('/store', 'store')->name('categoryAttribute.store');
            Route::post('/update/{categoryAttribute}', 'update')->name('categoryAttribute.update');
            Route::get('/show', 'show')->name('categoryAttribute.show');
            Route::post('/menu-update', 'menuUpdate')->name('category.menu.update');
            Route::delete('/{categoryAttribute}/destroy', 'destroy')->name('categoryAttribute.destroy');
            Route::get('/category-attribute/{category}/add', 'getCategoryAttribute')->name('getCategoryAttribute');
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
            Route::get('/products/{product}/approve', 'approve')->name('product.approve');
        });

        // Qr
        Route::controller(QrController::class)->group(function () {
            Route::get('/qrs', 'index')->name('qr.index');
            Route::get('/qrs/create', 'create')->name('qr.create');
            Route::get('/qrs/{qr}/approve', 'approve')->name('qr.approve');
            Route::get('/qr/{qr}/show', 'show')->name('qr.show');
            Route::delete('/qrs/{qr}/delete', 'destroy')->name('qr.destroy');
            Route::get('/qr/product-details/{id}', 'getProductDetails')->name('qr.product.details');
            Route::post('/qr/store', 'store')->name('qr.store');
            Route::get('/qr/{id}/download-svg', 'downloadSvg')->name('qr.download.svg');
            Route::get('/qr/{id}/download-png', 'downloadPng')->name('qr.download.png');
            Route::get('/qr/{id}/view-png', 'viewQr')->name('qr.view.png');
            Route::get('/qr/{qr}/edit', 'edit')->name('qr.edit');
            Route::post('/qr/{qr}/update', 'update')->name('qr.update');
            Route::get('/qr/user-details/{id}', 'getUserDetails')->name('qr.user.details');
            Route::get('/qr/products-by-category/{category_id}', 'getProductsByCategory')->name('qr.products.by.category');
        });

        // QR Transfer & Marketplace
        Route::controller(\App\Http\Controllers\Admin\QrTransferController::class)->group(function () {
            Route::get('/qr-transfer', 'index')->name('qr_transfer.index');
            Route::get('/qr-transfer/create', 'create')->name('qr_transfer.create');
            Route::post('/qr-transfer/store', 'store')->name('qr_transfer.store');

            // Buy & Cancel Actions
            Route::post('/qr-transfer/buy/{id}', 'buyListing')->name('qr_transfer.buy');
            Route::post('/qr-transfer/cancel/{id}', 'cancelListing')->name('qr_transfer.cancel');

            // Purchase Approval/Rejection
            Route::post('/qr-transfer/approve/{id}', 'approvePurchase')->name('qr_transfer.approve');
            Route::post('/qr-transfer/reject/{id}', 'rejectPurchase')->name('qr_transfer.reject');
        });

        // Referral Module
        Route::controller(\App\Http\Controllers\Admin\ReferralController::class)->group(function () {
            Route::get('/referral-settings', 'index')->name('referral.index');
            Route::post('/referral-settings', 'update')->name('referral.update');
            Route::get('/referral-terms', 'getTerms')->name('referral.terms');
            Route::get('/referral-rewards', 'rewards')->name('referral.rewards');
        });



        // Generate Settings
        Route::controller(GeneraleSettingController::class)->group(function () {
            Route::get('/generale-setting', 'index')->name('generale-setting.index');
            Route::post('/generale-setting', 'update')->name('generale-setting.update')->middleware('demoMode');
            Route::post('/generale-update-command', 'updateCommand')->name('generale-setting.update.command');
            Route::get('/ai-prompts', 'aiPromptIndex')->name('aiPrompt.index');
            Route::post('/ai-prompts/update', 'aiPromptUpdate')->name('aiPrompt.update')->middleware('demoMode');
            Route::get('/ai-prompts/configure', 'aiPromptConfigure')->name('aiPrompt.configure');
            Route::post('/ai-prompts/configure/update', 'aiPromptConfigureUpdate')->name('aiPrompt.configure.update')->middleware('demoMode');
        });

        // business settings
        Route::controller(BusinessSetupController::class)->group(function () {
            Route::get('/business-setting', 'index')->name('business-setting.index');
            Route::post('/business-setting', 'update')->name('business-setting.update')->middleware('demoMode');

            Route::get('/business-shop', 'shop')->name('business-setting.shop');
            Route::post('/business-shop', 'shopUpdate')->name('business-setting.shop.update')->middleware('demoMode');

            Route::get('/business-withdraw', 'withdraw')->name('business-setting.withdraw');
            Route::post('/business-withdraw', 'withdrawUpdate')->name('business-setting.withdraw.update')->middleware('demoMode');

            Route::get('/business-shop/toggle-pos', 'togglePOS')->name('business-setting.shop.toggle-pos');
            Route::get('/business-shop/toggle-register', 'toggleRegister')->name('business-setting.shop.toggle-register');
        });

        // social links
        Route::controller(SocialLinkController::class)->group(function () {
            Route::get('/social-links', 'index')->name('socialLink.index');
            Route::post('/social-links/{socialLink}', 'update')->name('socialLink.update');
            Route::get('/social-links/{socialLink}/toggle', 'toggle')->name('socialLink.toggle');
        });

        // theme color
        Route::controller(ThemeColorController::class)->group(function () {
            Route::get('/home-screens', 'index')->name('themeColor.index');
            Route::post('/home-screens', 'update')->name('themeColor.update');
            Route::post('/home-screens/change', 'change')->name('themeColor.change');
            Route::get('/theme-status/{homeTheme}', 'themeStatus')->name('themeColor.status');
            Route::get('/offer-banners/{homeTheme}', 'offerBannerIndex')->name('offerBanner.index');
            Route::get('/offer-banner/{offerBanner}/edit', 'offerBannerEdit')->name('offerBanner.edit');
            Route::put('/offer-banner/{offerBanner}/update', 'offerBannerUpdate')->name('offerBanner.update')->middleware('demoMode');
        });

        // Logout
        Route::controller(LoginController::class)->group(function () {
            Route::post('/logout', 'logout')->name('logout');
        });

        //  mail configuration
        Route::controller(MailConfigurationController::class)->group(function () {
            Route::get('/mail-configuration', 'index')->name('mailConfig.index');
            Route::put('/mail-configuration', 'update')->name('mailConfig.update');
            Route::post('/send-test-mail', 'sendTestMail')->name('mailConfig.sendTestMail');
        });

        // payment gateway
        Route::controller(PaymentGatewayController::class)->group(function () {
            Route::get('/payment-gateway', 'index')->name('paymentGateway.index');
            Route::post('/payment-gateway/{paymentGateway}/update', 'update')->name('paymentGateway.update')->middleware('demoMode');
            Route::get('/payment-gateway/{paymentGateway}/toggle', 'toggle')->name('paymentGateway.toggle')->middleware('demoMode');
        });

        // contact us
        Route::controller(ContactUsController::class)->group(function () {
            Route::get('/contact-us', 'index')->name('contactUs.index');
            Route::post('/contact-us/{contactUs?}', 'update')->name('contactUs.update');
        });

        // support route
        Route::controller(SupportController::class)->group(function () {
            Route::get('/supports', 'index')->name('support.index');
            Route::get('/support/{support}/delete', 'delete')->name('support.delete');
        });

        // profile
        Route::controller(ProfileController::class)->group(function () {
            Route::get('/profile', 'index')->name('profile.index');
            Route::get('/profile/edit', 'edit')->name('profile.edit');
            Route::put('/profile/update', 'update')->name('profile.update');
            Route::get('/profile/change-password', 'changePassword')->name('profile.change-password');
            Route::put('/profile/change-password/update', 'updatePassword')->name('profile.change-password.update')->middleware('demoMode');
        });

        // customer route
        Route::controller(CustomerController::class)->group(function () {
            Route::get('/customers', 'index')->name('customer.index');
            Route::get('/customers/create', 'create')->name('customer.create');
            Route::post('/customers/store', 'store')->name('customer.store');
            Route::get('/customers/{user}', 'show')->name('customer.show');
            Route::get('/customers/{user}/edit', 'edit')->name('customer.edit');
            Route::put('/customers/{user}/update', 'update')->name('customer.update');
            Route::get('/customers/{user}/destroy', 'destroy')->name('customer.destroy');
            Route::get('/customers/{user}/toggle', 'statusToggle')->name('customer.toggle');
            Route::post('/customers/{user}/reset-password', 'resetPassword')->name('customer.reset-password')->middleware('demoMode');
        });

        // firebase route
        Route::controller(FirebaseController::class)->group(function () {
            Route::get('/firebase-config', 'index')->name('firebase.index');
            Route::post('/firebase-config', 'update')->name('firebase.update');
        });

        // language routes
        Route::controller(LanguageController::class)->group(function () {
            Route::get('/language', 'index')->name('language.index');
            Route::get('/language/create', 'create')->name('language.create');
            Route::post('/language/store', 'store')->name('language.store')->middleware('demoMode');
            Route::get('/language/{language}/edit', 'edit')->name('language.edit');
            Route::put('/language/{language}/update', 'update')->name('language.update')->middleware('demoMode');
            Route::get('/language/{language}/delete', 'delete')->name('language.delete')->middleware('demoMode');
            Route::post('/language/{language}/export', 'export')->name('language.export');
            Route::post('/language/{language}/import', 'import')->name('language.import')->middleware('demoMode');
            Route::get('/language/{language}/set-default', 'setDefault')->name('language.setDefault')->middleware('demoMode');
        });

        // Customer Notification route
        Route::controller(CustomerNotificationController::class)->group(function () {
            Route::get('/customer-notifications', 'index')->name('customerNotification.index');
            Route::get('/customer-notification/filter', 'filter')->name('customerNotification.filter');
            Route::post('/customer-notification-send', 'send')->name('customerNotification.send');
        });

        // employee management route
        Route::controller(EmployeeManageController::class)->group(function () {
            Route::get('/moderators', 'index')->name('employee.index');
            Route::get('/moderators/create', 'create')->name('employee.create');
            Route::post('/moderators/store', 'store')->name('employee.store');
            Route::put('/moderators/{user}/update', 'update')->name('employee.update');
            Route::get('/moderators/{user}/destroy', 'destroy')->name('employee.destroy');
            Route::post('moderators/{user}/reset-password', 'resetPassword')->name('employee.reset-password');
            Route::get('/moderators/{user}/permission', 'permission')->name('employee.permission');
            Route::post('/moderators/{user}/permission', 'updatePermission')->name('employee.permission.update');
        });

        // role permission route
        Route::controller(RolePermissionController::class)->group(function () {
            Route::get('/roles', 'index')->name('role.index');
            Route::post('/role/store', 'store')->name('role.store');
            Route::put('/role/{role}/update', 'update')->name('role.update');
            Route::get('/role/{role}/destroy', 'destroy')->name('role.destroy');
            Route::get('/role/{role}/permission', 'rolePermission')->name('role.permission');
            Route::post('/role/{role}/permission', 'updateRolePermission')->name('role.permission.update');
        });

        // verification management route
        Route::controller(VerifyManageController::class)->group(function () {
            Route::get('/verifications', 'index')->name('verification.index');
            Route::post('/verification/update', 'update')->name('verification.update');
        });

        // social login route
        Route::controller(SocialAuthController::class)->group(function () {
            Route::get('/social-auth', 'index')->name('socialAuth.index');
            Route::post('/social-auth/{socialAuth}/update', 'update')->name('socialAuth.update');
            Route::get('/social-auth/{socialAuth}/toggle', 'toggle')->name('socialAuth.toggle');
        });

        // google reCaptcha route
        Route::controller(GoogleReCaptchaController::class)->group(function () {
            Route::get('/google-re-captcha', 'index')->name('googleReCaptcha.index');
            Route::post('/google-re-captcha', 'update')->name('googleReCaptcha.update');
        });





        // currency route
        Route::controller(CurrencyController::class)->group(function () {
            Route::get('/currencies', 'index')->name('currency.index');
            Route::get('/currency/create', 'create')->name('currency.create');
            Route::post('/currency/store', 'store')->name('currency.store');
            Route::get('/currency/{currency}/edit', 'edit')->name('currency.edit');
            Route::put('/currency/{currency}/update', 'update')->name('currency.update');
            Route::get('/currency/{currency}/toggle', 'toggle')->name('currency.toggle');
            Route::get('/currency/{currency}/destroy', 'destroy')->name('currency.destroy')->middleware('demoMode');
        });

        // cms menu route
        Route::controller(MenuController::class)->group(function () {
            Route::get('/menus', 'index')->name('menu.index');
            Route::get('/menu/create', 'create')->name('menu.create');
            Route::post('/menu/store', 'store')->name('menu.store');
            Route::get('/menu/{menu}/edit', 'edit')->name('menu.edit');
            Route::post('/menu/{menu}/update', 'update')->name('menu.update');
            Route::get('/menu/{menu}/remove', 'remove')->name('menu.remove');
            Route::get('/menu/{menu}/destroy', 'destroy')->name('menu.destroy')->middleware('demoMode');
            Route::post('/menu/sort', 'sort')->name('menu.sort');
            Route::post('/menu/drag', 'drag')->name('menu.drag');
        });

        // page route
        Route::controller(PageController::class)->group(function () {
            Route::get('/pages', 'index')->name('page.index');
            Route::get('/page/create', 'create')->name('page.create');
            Route::post('/page/store', 'store')->name('page.store');
            Route::get('/page/{page}/show', 'show')->name('page.show');
            Route::get('/page/{page}/edit', 'edit')->name('page.edit');
            Route::put('/page/{page}/update', 'update')->name('page.update');
            Route::get('/page/{page}/destroy', 'destroy')->name('page.destroy')->middleware('demoMode');
            Route::post('/generate-page-ai-data', 'generateAIData')->name('page.generate.AI.data');
        });

        // country route
        Route::controller(CountryController::class)->group(function () {
            Route::get('/countries', 'index')->name('country.index');
            Route::post('/country/store', 'store')->name('country.store');
            Route::put('/country/{country}/update', 'update')->name('country.update');
            Route::get('/country/{country}/toggle', 'toggle')->name('country.toggle');
            Route::get('/country/{country}/destroy', 'destroy')->name('country.destroy')->middleware('demoMode');
        });

        // footer route
        Route::controller(FooterController::class)->group(function () {
            Route::get('/footers', 'index')->name('footer.index');
            Route::post('/footer/{footer}/update', 'update')->name('footer.update');
            Route::put('/footer/{footerItem}/item-update', 'updateItem')->name('footer.update.item');
            Route::get('/footer/{footerItem}/destroy', 'destroy')->name('footer.destroy')->middleware('demoMode');
            Route::post('/footer/sort', 'itemSort')->name('footer.itemSort');
            Route::post('/footer/section-sort', 'sectionSort')->name('footer.sectionSort');
            Route::post('/footer/added-new', 'addedNew')->name('footer.addedNew');
            Route::post('/footer/disabled', 'disabled')->name('footer.disabled');
        });

        Route::controller(FooterController::class)->group(function () {
            Route::get('/footers', 'index')->name('footer.index');
        });

        // User Management route
        Route::controller(\App\Http\Controllers\Admin\UserManagementController::class)->group(function () {
            Route::get('/user-management', 'index')->name('user-management.index');
            Route::get('/user-management/create', 'create')->name('user-management.create');
            Route::post('/user-management/store', 'store')->name('user-management.store');
            Route::get('/user-management/{user}/edit', 'edit')->name('user-management.edit');
            Route::get('/user-management/{user}/show', 'show')->name('user-management.show');
            Route::post('/user-management/{user}/update', 'update')->name('user-management.update');
            Route::get('/user-management/{user}/destroy', 'destroy')->name('user-management.destroy');
            Route::get('/user-management/{user}/toggle', 'statusToggle')->name('user-management.toggle');
            Route::post('/user-management/{user}/reset-password', 'resetPassword')->name('user-management.reset-password');
        });

        // Company Management route
        Route::controller(\App\Http\Controllers\Admin\CompanyController::class)->group(function () {
            Route::get('/companies', 'index')->name('company.index');
            Route::get('/company/create', 'create')->name('company.create');
            Route::post('/company/store', 'store')->name('company.store');
            Route::get('/company/{id}/edit', 'edit')->name('company.edit');
            Route::post('/company/{id}/update', 'update')->name('company.update');
            Route::get('/company/{id}/destroy', 'destroy')->name('company.destroy');
        });

        // Payment Orders route
        Route::controller(\App\Http\Controllers\Admin\PaymentOrderController::class)->group(function () {
            Route::get('/payment-orders', 'index')->name('payment_orders.index');
            Route::get('/payment-orders/create', 'create')->name('payment_orders.create');
            Route::post('/payment-orders/store', 'store')->name('payment_orders.store');
            Route::get('/payment-orders/{id}/edit', 'edit')->name('payment_orders.edit');
            Route::put('/payment-orders/{id}/update', 'update')->name('payment_orders.update');
            Route::delete('/payment-orders/{id}/destroy', 'destroy')->name('payment_orders.destroy');
            Route::post('/payment-orders/{id}/status', 'updateStatus')->name('payment_orders.status');
        });

        // Manage Admin Users
        Route::controller(\App\Http\Controllers\Admin\ManageAdminUserController::class)->group(function () {
            Route::get('/manage-admin-users', 'index')->name('manage-admin-user.index');
            Route::get('/manage-admin-users/create', 'create')->name('manage-admin-user.create');
            Route::post('/manage-admin-users/store', 'store')->name('manage-admin-user.store');
            Route::get('/manage-admin-users/{id}/edit', 'edit')->name('manage-admin-user.edit');
            Route::get('/manage-admin-users/{id}/show', 'show')->name('manage-admin-user.show');
            Route::post('/manage-admin-users/{id}/update', 'update')->name('manage-admin-user.update');
            Route::get('/manage-admin-users/{id}/destroy', 'destroy')->name('manage-admin-user.destroy');
            Route::get('/manage-admin-users/{id}/toggle', 'statusToggle')->name('manage-admin-user.toggle');
        });

        // Mod Requests route
        Route::controller(\App\Http\Controllers\Admin\ModRequestController::class)->group(function () {
            Route::get('/mod-requests', 'index')->name('mod-request.index');
            Route::get('/mod-request/create', 'create')->name('mod-request.create');
            Route::post('/mod-request/store', 'store')->name('mod-request.store');
            Route::get('/mod-request/{id}/edit', 'edit')->name('mod-request.edit');
            Route::put('/mod-request/{id}/update', 'update')->name('mod-request.update');
            Route::get('/mod-request/{id}/destroy', 'destroy')->name('mod-request.destroy');
            Route::get('/mod-request/{id}/approve', 'approve')->name('mod-request.approve');
            Route::get('/mod-request/{id}/reject', 'reject')->name('mod-request.reject');
        });

        // notification route
        Route::controller(NotificationController::class)->group(function () {
            Route::get('/new-notifications', 'index')->name('dashboard.notification');
            Route::get('/notifications', 'show')->name('notification.show');
            Route::get('/notification/{notification}/read', 'markAsRead')->name('notification.read');
            Route::get('/notification/{notification}/destroy', 'destroy')->name('notification.destroy');
            Route::get('/notification/read-all', 'markAllAsRead')->name('notification.readAll');
        });

    });

    // Route::middleware(['auth'])->group(function () {
    //     // Plans
    //     Route::controller(\App\Http\Controllers\Admin\PlanController::class)->group(function () {
    //         Route::get('/plans', 'index')->name('plan.index');
    //         Route::get('/plan/create', 'create')->name('plan.create');
    //         Route::post('/plan/store', 'store')->name('plan.store');
    //         Route::get('/plan/{plan}/edit', 'edit')->name('plan.edit');
    //         Route::put('/plan/{plan}/update', 'update')->name('plan.update');
    //         Route::get('/plan/{plan}/destroy', 'destroy')->name('plan.destroy');
    //         Route::get('/plan/{plan}/toggle', 'statusToggle')->name('plan.toggle');
    //     });
    // });
});


