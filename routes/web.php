<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\Shop\SubscriptionController;
use App\Http\Controllers\CreateSuperAdmin;
use App\Http\Controllers\Admin\CheckOnlineUserController;
use App\Http\Controllers\Gateway\PaymentGatewayController;
use App\Http\Controllers\PassportStorageSupportController;
use App\Http\Controllers\Gateway\PayTabs\ProcessController;
use App\Http\Controllers\Gateway\Bkash\ExecutePaymentController;
use App\Http\Controllers\Gateway\PayPal\ProcessController as PayPalProcessController;
use App\Http\Controllers\QrPageController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\Admin\QrController;
use App\Http\Controllers\Customer\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\UserWebsiteController;
use Illuminate\Support\Facades\Cookie;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/theme-switcher/{name?}', function ($name = null) {
    if ($name && in_array($name, ['NovaStore', 'MegaMart', 'NextMart', 'PrimeCart', 'UltraMart'])) {
        $cookie = cookie('theme_name', $name, 10);
        return redirect('/')->withCookie($cookie);
    }
    return redirect('/');
});

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::controller(CreateSuperAdmin::class)->middleware('guest')->group(function () {
    Route::get('/create-root', 'index')->name('create.root');
    Route::any('/create-superadmin', 'store')->name('create.superadmin');
});

// Change language
Route::get('/change-language', function () {
    if (request()->language) {
        App::setLocale(request()->language);
        session()->put('locale', request()->language);
    }

    return back();
})->name('change.language');

// Install Passport and storage routes
Route::controller(PassportStorageSupportController::class)->group(function () {
    Route::get('/install-passport', 'index')->name('passport.install.index');
    Route::get('/seeder-run', 'seederRun')->name('seeder.run.index');
    Route::get('/storage-install', 'storageInstall')->name('storage.install.index');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/auth/{provider}/callback', 'callback');
    Route::post('/auth/{provider}/callback', 'callback');
});

// Payment gateway routes
Route::controller(PaymentGatewayController::class)->group(function () {
    // payment routes
    Route::get('/order/{payment}/payment', 'payment')->name('order.payment');

    // success and cancel routes for payment
    Route::get('/order/{payment}/payment/success', 'paymentSuccess')->name('order.payment.success');
    Route::get('/order/{payment}/payment/cancel', 'paymentCancel')->name('order.payment.cancel');

    // success and cancel routes for callback
    Route::get('/payment/{payment}/callback-success', 'success')->name('payment.success');
    Route::get('/payment/{payment}/callback-cancel', 'cancel')->name('payment.cancel');

    // success and cancel routes for callback
    Route::post('/payment/{payment}/callback-success', 'success')->name('payment.success');
    Route::post('/payment/{payment}/callback-cancel', 'cancel')->name('payment.cancel');
});

//Paypal Payment success
Route::get('/paypal/{paypalPayment}/success', [PayPalProcessController::class, 'success'])->name('paypal.payment.success');

// Bkash Payment execute
Route::get('/bkash-payment/{payment}/execute', [ExecutePaymentController::class, 'index'])->name('bkash.payment.execute');

// Paytabs payment execute
Route::match(['get', 'post'], '/paytabs/{payment}/callback', [ProcessController::class, 'callback'])->name('paytabs.payment.callback');


// check user is online or not
Route::post('/update/last/seen', [CheckOnlineUserController::class, 'checkOnlineStatus']);

// QR Code Public Page
Route::get('/qr/{qr_id}/show', [QrPageController::class, 'show'])->name('qr.show');

// Captcha Routes
Route::get('/captcha/image', [CaptchaController::class, 'generate'])->name('captcha.generate');
Route::get('/captcha/refresh', [CaptchaController::class, 'refresh'])->name('captcha.refresh');

// Public Registration Routes
Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register')->name('register.submit');
});

// QR Routes
Route::get('/qrs', [HomeController::class, 'allProducts'])->name('public_qrs.all');
Route::get('/product/{id}', [HomeController::class, 'showProduct'])->name('product.show');

// Public Lists
Route::get('/clients', [HomeController::class, 'allClients'])->name('clients.all');
Route::get('/client/{id}/qrs', [HomeController::class, 'clientProducts'])->name('client.public_qrs');
Route::get('/search/suggestions', [HomeController::class, 'searchSuggestions'])->name('search.suggestions');
// Route::get('/generated-qrs', [HomeController::class, 'allQrs'])->name('qrs.all'); // Removed

// Static Pages
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/about', [HomeController::class, 'about'])->name('about');



// Admin: User Website Management
Route::middleware(['auth', 'web'])->prefix('admin')->name('admin.')->group(function () {
    // Admin listing (role 1 & 2)
    Route::get('/websites', [UserWebsiteController::class, 'index'])->name('website.index');
    // Admin editing another user's site
    Route::get('/websites/{userId}/edit', [UserWebsiteController::class, 'edit'])->name('website.edit');
    Route::post('/websites/{userId}/update', [UserWebsiteController::class, 'update'])->name('website.update');
    // Client edits own site
    Route::get('/my-website', [UserWebsiteController::class, 'edit'])->name('website.my');
    Route::post('/my-website', [UserWebsiteController::class, 'update'])->name('website.my.update');
});

// Create Storage Link (Useful for Hostinger / Shared Hosting)
Route::get('/create-storage-link', function () {
    $targetFolder = public_path('storage');
    $storageFolder = storage_path('app/public');

    if (file_exists($targetFolder) || is_link($targetFolder)) {
        if (is_link($targetFolder)) {
            unlink($targetFolder);
        } else {
            \Illuminate\Support\Facades\File::deleteDirectory($targetFolder);
        }
    }

    // Try native symlink
    if (function_exists('symlink')) {
        try {
            if (@symlink($storageFolder, $targetFolder)) {
                return 'Success: Storage link created using native PHP symlink!';
            }
        } catch (\Throwable $e) {
            // Log it or ignore
        }
    }

    // Complete fallback - physically copy the folder because symlink and exec() are completely disabled
    try {
        \Illuminate\Support\Facades\File::copyDirectory($storageFolder, $targetFolder);
        return 'Success! Your files system configuration has been permanently updated to save directly to the public folder. You no longer need to click this link when uploading new images!';
    } catch (\Throwable $e2) {
        return 'Failed completely: Could not create symlinks or copy directory. Error: ' . $e2->getMessage();
    }
});

// User Landing Pages (public: domain/username)
Route::get('/{username}', [HomeController::class, 'userLanding'])->name('user.landing');

// Handle Frontend Page Load & Old QR Redirects (Universal Catch-All)
Route::get('/{any}', [QrController::class, 'redirectOldQr'])->where('any', '.*');

