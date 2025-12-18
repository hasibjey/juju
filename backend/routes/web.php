<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CustomerContoller;
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Permission\PermissionController;
use App\Http\Controllers\Permission\RoleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShippingCostContoller;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\SocialController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verify'])->name('dashboard');

Route::middleware(['auth', 'verify'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Permission management routes
    Route::controller(PermissionController::class)->prefix('permission')->name('permission.')->group(function () {
        Route::get('/', 'index')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Role management routes
    Route::controller(RoleController::class)->prefix('role')->name('role.')->group(function () {
        Route::get('/', 'index')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Admin management routes
    Route::controller(RegisteredUserController::class)->prefix('admins')->name('admins.')->group(function () {
        Route::get('/', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::get('/password/reset/{id}', 'reset')->name('password.reset');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Navigation management routes
    Route::controller(NavigationController::class)->prefix('navigation')->name('navigation.')->group(function () {
        Route::get('/', 'index')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/status', 'status')->name('status');
        Route::post('/update', 'update')->name('update');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Category management routes
    Route::controller(CategoryController::class)->prefix('category')->name('category.')->group(function () {
        Route::get('/', 'index')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::post('/status', 'status')->name('status');
        Route::get('/image/destroy/{id}', 'imageDelete');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Brand management routes
    Route::controller(BrandController::class)->prefix('brand')->name('brand.')->group(function () {
        Route::get('/', 'index')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::post('/status', 'status')->name('status');
        Route::get('/image/destroy/{id}', 'imageDelete');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Color management routes
    Route::controller(ColorController::class)->prefix('color')->name('color.')->group(function () {
        Route::get('/', 'index')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::get('/image/destroy/{id}', 'imageDelete');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Size management routes
    Route::controller(SizeController::class)->prefix('size')->name('size.')->group(function () {
        Route::get('/', 'index')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::get('/image/destroy/{id}', 'imageDelete');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Product management routes
    Route::controller(ProductController::class)->prefix('product')->name('product.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::get('/thumbnail/destroy/{id}', 'thumbnailDestroy');
        Route::get('/gallery/destroy/{id}', 'galleryDestroy');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    //Product management routes
    Route::controller(CustomerContoller::class)->prefix('customer')->name('customer.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Shipping management routes
    Route::controller(ShippingCostContoller::class)->prefix('shipping/cost')->name('shipping.cost.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::get('/destroy/{id}', 'destroy')->name('destroy');
    });

    // Coupon managment route
    Route::controller(CouponController::class)->prefix('coupon')->name('coupon.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::post('/status', 'status')->name('status');
        Route::get('/destroy/{id}', 'destroy')->name('destry');
    });

    Route::controller(OrderController::class)->prefix('order')->name('order.')->group(function () {
        Route::get('pending', 'pending')->name('pending');
        Route::get('processing', 'processing')->name('processing');
        Route::get('ondelivery', 'ondelivery')->name('ondelivery');
        Route::get('success', 'success')->name('success');
        Route::get('cancle', 'cancle')->name('cancle');
        Route::post('status', 'status')->name('status');
        Route::get('invoice/{invoice}', 'invoiceView')->name('invoice.view');
    });

    Route::controller(SocialController::class)->prefix('social')->name('social.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
    });

});

require __DIR__.'/auth.php';
