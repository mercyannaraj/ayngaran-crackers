<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\AdminController;

// ✅ Admin Auth Routes (middleware இல்லாம)
Route::get('/admin/login',  [AdminController::class, 'loginPage'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'loginPost'])->name('admin.login.post');
Route::post('/admin/logout',[AdminController::class, 'logout'])->name('admin.logout');

// ✅ Admin Protected Routes (ஒரே ஒரு group மட்டும்)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/enquiries', [AdminController::class, 'enquiries'])->name('admin.enquiries');
    Route::get('/products',  [AdminController::class, 'products'])->name('admin.products');
    Route::get('/users',     [AdminController::class, 'users'])->name('admin.users');
    Route::get('/settings',  [AdminController::class, 'settings'])->name('admin.settings');
    
    // Orders
    Route::get('/orders',               [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}',          [AdminController::class, 'orderShow'])->name('admin.orders.show');
    Route::put('/orders/{id}',          [AdminController::class, 'orderUpdate'])->name('admin.orders.update');
    Route::delete('/orders/{id}',       [AdminController::class, 'orderDestroy'])->name('admin.orders.destroy');
    
    Route::post('/products/store',      [AdminController::class, 'productStore'])->name('admin.products.store');
    Route::put('/products/{id}',        [AdminController::class, 'productUpdate'])->name('admin.products.update');
    Route::delete('/products/{id}',     [AdminController::class, 'productDestroy'])->name('admin.products.destroy');
});

// ✅ Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [HomeController::class, 'enquiry'])->name('enquiry');
Route::get('/quick-enquiry', [HomeController::class, 'quickEnquiry'])->name('quick-enquiry');
Route::get('/safety-tips', [HomeController::class, 'safetyTips'])->name('safety-tips');
Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');

// ✅ Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update-multiple', [CartController::class, 'updateMultiple'])->name('cart.update-multiple');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('/payment/{order}', [CartController::class, 'payment'])->name('payment.page');
Route::post('/payment/confirm/{order}', [CartController::class, 'confirmPayment'])->name('payment.confirm');

Route::get('/login', function () {
    return redirect('/');
})->name('login');

