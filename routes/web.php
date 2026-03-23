<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC ROUTES =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/collections', [ProductController::class, 'index'])->name('collections');
Route::get('/search', [ProductController::class, 'search'])->name('search');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Static/Info Pages
Route::get('/teamwear', [PageController::class, 'teamwear'])->name('teamwear');
Route::get('/track-order', [PageController::class, 'trackOrder'])->name('track.order');
Route::post('/track-order', [PageController::class, 'trackOrderSubmit'])->name('track.order.submit');
Route::get('/customization', [PageController::class, 'customization'])->name('customization');
Route::post('/customization', [PageController::class, 'customizationSubmit'])->name('customization.submit');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/offers', [PageController::class, 'offers'])->name('offers');

// Cart (public — user adds items without logging in)
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/coupon/apply', [App\Http\Controllers\CouponController::class, 'apply'])->name('coupon.apply');
Route::post('/coupon/remove', [App\Http\Controllers\CouponController::class, 'remove'])->name('coupon.remove');

// ===== CHECKOUT — AUTH REQUIRED =====
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('place.order');
    Route::post('/payment/verify', [OrderController::class, 'verifyPayment'])->name('payment.verify');
    Route::get('/order/success/{order_number}', [OrderController::class, 'success'])->name('order.success');
    
    // Wishlist Routes
    Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}/toggle', [\App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

// Delivery Webhooks (Public)
Route::post('/webhooks/delivery/{partner_id}', [\App\Http\Controllers\Api\DeliveryWebhookController::class, 'handle']);

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ===== ADMIN LOGIN & REGISTRATION (separate from user login) =====
Route::get('/admin/login', [App\Http\Controllers\Admin\AdminLoginController::class, 'showLogin'])
    ->name('admin.login')
    ->middleware('guest');
Route::post('/admin/login', [App\Http\Controllers\Admin\AdminLoginController::class, 'login'])
    ->middleware('guest');
Route::post('/admin/logout', [App\Http\Controllers\Admin\AdminLoginController::class, 'logout'])
    ->name('admin.logout');

// Admin Registration
Route::get('/admin/register', [App\Http\Controllers\Admin\AdminRegisterController::class, 'showRegister'])
    ->name('admin.register')
    ->middleware('guest');
Route::post('/admin/register', [App\Http\Controllers\Admin\AdminRegisterController::class, 'register'])
    ->middleware('guest');

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
    
    // Inventory
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('delivery-partners', App\Http\Controllers\Admin\DeliveryPartnerController::class);
    Route::resource('orders', App\Http\Controllers\Admin\OrderController::class);
    
    // Support & Requests
    Route::get('/contacts', [App\Http\Controllers\Admin\AdminController::class, 'contacts'])->name('contacts');
    Route::get('/contacts/{id}', [App\Http\Controllers\Admin\AdminController::class, 'messageShow'])->name('contacts.show');
    Route::get('/customizations', [App\Http\Controllers\Admin\AdminController::class, 'customizations'])->name('customizations');
    Route::get('/customizations/{id}', [App\Http\Controllers\Admin\AdminController::class, 'customizationShow'])->name('customizations.show');
    
    // Systems & Marketing
    Route::resource('coupons', App\Http\Controllers\Admin\CouponController::class);
    Route::resource('offers', App\Http\Controllers\Admin\OfferController::class);
    Route::get('/settings', [App\Http\Controllers\Admin\AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [App\Http\Controllers\Admin\AdminController::class, 'updateSettings'])->name('settings.update');

    // Home Table Controls
    Route::get('/home-table', [App\Http\Controllers\Admin\HomeTableController::class, 'index'])->name('home_table');
    Route::post('/home-table', [App\Http\Controllers\Admin\HomeTableController::class, 'update'])->name('home_table.update');
});

// ===== PROFILE =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
