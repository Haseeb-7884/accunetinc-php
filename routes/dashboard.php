<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\Vendor;
use Illuminate\Support\Facades\Route;

// Signing in
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::post('/login/reset', [PasswordController::class, 'sendLink'])->name('password.email');
});
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// The links in our emails: "password" to reset it, "invite" for new vendors.
Route::get('/account/{kind}/{token}', [PasswordController::class, 'edit'])->whereIn('kind', ['password', 'invite'])->name('password.edit');
Route::post('/account/{kind}', [PasswordController::class, 'store'])->whereIn('kind', ['password', 'invite'])->name('password.store');

// auth.session signs other browsers out after a password change.
Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::put('/account/password', [PasswordController::class, 'update'])->name('password.change');
    Route::post('/uploads', UploadController::class)->name('uploads');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', Admin\OverviewController::class)->name('overview');

        Route::get('/inbox', [Admin\InboxController::class, 'index'])->name('inbox');
        Route::patch('/inbox/{submission}', [Admin\InboxController::class, 'update'])->name('inbox.update');
        Route::delete('/inbox/{submission}', [Admin\InboxController::class, 'destroy'])->name('inbox.destroy');

        Route::get('/vendors', [Admin\VendorController::class, 'index'])->name('vendors');
        Route::post('/vendors', [Admin\VendorController::class, 'store'])->name('vendors.store');
        Route::put('/vendors/{vendor}', [Admin\VendorController::class, 'update'])->name('vendors.update');
        Route::patch('/vendors/{vendor}', [Admin\VendorController::class, 'terms'])->name('vendors.terms');
        Route::post('/vendors/{vendor}/approve', [Admin\VendorController::class, 'approve'])->name('vendors.approve');
        Route::post('/vendors/{vendor}/status', [Admin\VendorController::class, 'status'])->name('vendors.status');
        Route::delete('/vendors/{vendor}', [Admin\VendorController::class, 'destroy'])->name('vendors.destroy');

        Route::get('/products', [Admin\ProductController::class, 'index'])->name('products');
        Route::post('/products', [Admin\ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [Admin\ProductController::class, 'update'])->name('products.update');
        Route::patch('/products/{product}', [Admin\ProductController::class, 'review'])->name('products.review');
        Route::delete('/products/{product}', [Admin\ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/services', [Admin\ServiceController::class, 'index'])->name('services');
        Route::post('/services', [Admin\ServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [Admin\ServiceController::class, 'update'])->name('services.update');
        Route::post('/services/{service}/toggle', [Admin\ServiceController::class, 'toggle'])->name('services.toggle');
        Route::delete('/services/{service}', [Admin\ServiceController::class, 'destroy'])->name('services.destroy');

        Route::get('/faqs', [Admin\FaqController::class, 'index'])->name('faqs');
        Route::post('/faqs', [Admin\FaqController::class, 'store'])->name('faqs.store');
        Route::put('/faqs/{faq}', [Admin\FaqController::class, 'update'])->name('faqs.update');
        Route::post('/faqs/{faq}/toggle', [Admin\FaqController::class, 'toggle'])->name('faqs.toggle');
        Route::delete('/faqs/{faq}', [Admin\FaqController::class, 'destroy'])->name('faqs.destroy');

        Route::get('/insights', [Admin\ArticleController::class, 'index'])->name('articles');
        Route::post('/insights', [Admin\ArticleController::class, 'store'])->name('articles.store');
        Route::put('/insights/{article}', [Admin\ArticleController::class, 'update'])->name('articles.update');
        Route::post('/insights/{article}/toggle', [Admin\ArticleController::class, 'toggle'])->name('articles.toggle');
        Route::delete('/insights/{article}', [Admin\ArticleController::class, 'destroy'])->name('articles.destroy');

        Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::put('/settings/plans/{plan}', [Admin\SettingController::class, 'updatePlan'])->name('settings.plan');

        Route::get('/commissions', [Admin\CommissionController::class, 'index'])->name('commissions');
        Route::patch('/commissions/vendors/{vendor}', [Admin\CommissionController::class, 'vendor'])->name('commissions.vendor');
        Route::patch('/commissions/products/{product}', [Admin\CommissionController::class, 'product'])->name('commissions.product');
        Route::post('/commissions/vendors/{vendor}/settle', [Admin\CommissionController::class, 'settle'])->name('commissions.settle');

        Route::get('/sales', [Admin\SaleController::class, 'index'])->name('sales');
        Route::patch('/sales/{sale}', [Admin\SaleController::class, 'update'])->name('sales.update');

        Route::get('/system', [Admin\SystemController::class, 'index'])->name('system');
        Route::delete('/system/images', [Admin\SystemController::class, 'destroyImages'])->name('system.images');
    });

    Route::prefix('vendor')->name('vendor.')->group(function () {
        Route::middleware('vendor')->group(function () {
            Route::get('/profile', [Vendor\ProfileController::class, 'edit'])->name('profile');
            Route::put('/profile', [Vendor\ProfileController::class, 'update'])->name('profile.update');
        });
        Route::middleware('vendor:approved')->group(function () {
            Route::get('/', Vendor\OverviewController::class)->name('overview');

            Route::get('/products', [Vendor\ProductController::class, 'index'])->name('products');
            Route::post('/products', [Vendor\ProductController::class, 'store'])->name('products.store');
            Route::put('/products/{product}', [Vendor\ProductController::class, 'update'])->name('products.update');
            Route::post('/products/{product}/archive', [Vendor\ProductController::class, 'archive'])->name('products.archive');
            Route::delete('/products/{product}', [Vendor\ProductController::class, 'destroy'])->name('products.destroy');

            Route::get('/sales', [Vendor\SaleController::class, 'index'])->name('sales');
            Route::post('/sales', [Vendor\SaleController::class, 'store'])->name('sales.store');
        });
    });
});
