<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    $categories = \App\Models\Product::select('category')->distinct()->pluck('category')->toArray();
    $featuredProducts = \App\Models\Product::limit(10)->get();
    return view('welcome-new', compact('categories', 'featuredProducts'));
})->name('home');

// Auth (compact)
Route::controller(AuthController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/register', 'registerForm')->name('register');
        Route::post('/register', 'register');
        Route::get('/login', 'loginForm')->name('login');
        Route::post('/login', 'login');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/logout', 'logout')->name('logout');
        Route::get('/profile', 'profile')->name('profile');
        Route::post('/profile/update', 'updateProfile')->name('profile.update');
    });
});

// Products
Route::controller(ProductController::class)->group(function () {
    Route::get('/products', 'index')->name('products.index');
    Route::get('/products/{id}', 'show')->name('products.show');
    Route::get('/search', 'search')->name('products.search');
    Route::get('/category/{category}', 'category')->name('category');
    Route::post('/products/{id}/review', 'storeReview')->middleware('auth')->name('review.store');
});

// Cart, Orders, Payments (auth required)
Route::middleware('auth')->group(function () {
    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart.index');
        Route::post('/cart/add/{id}', 'add')->name('cart.add');
        Route::post('/cart/update/{id}', 'update')->name('cart.update');
        Route::post('/cart/remove/{id}', 'remove')->name('cart.remove');
        Route::post('/cart/clear', 'clear')->name('cart.clear');
    });

    Route::controller(OrderController::class)->group(function () {
        Route::get('/orders', 'index')->name('orders.index');
        Route::get('/orders/{id}', 'show')->name('orders.show');
        Route::post('/checkout', 'checkout')->name('checkout');
        Route::post('/orders/{id}/status', 'updateStatus')->name('orders.status.update');
    });

    Route::controller(PaymentController::class)->group(function () {
        Route::get('/payment/{orderId}', 'show')->name('payment.show');
        Route::post('/payment/{orderId}/process', 'process')->name('payment.process');
        Route::post('/payment/{orderId}/cancel', 'cancel')->name('payment.cancel');
    });
});

// Admin
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('admin.dashboard');
        Route::get('/users', 'users')->name('admin.users');
        Route::get('/users/{id}/edit', 'editUser')->name('admin.users.edit');
        Route::put('/users/{id}', 'updateUser')->name('admin.users.update');
        Route::delete('/users/{id}', 'deleteUser')->name('admin.users.delete');

        Route::get('/products', 'products')->name('admin.products');
        Route::get('/products/create', 'createProduct')->name('admin.products.create');
        Route::post('/products', 'storeProduct')->name('admin.products.store');
        Route::get('/products/{id}/edit', 'editProduct')->name('admin.products.edit');
        Route::put('/products/{id}', 'updateProduct')->name('admin.products.update');
        Route::delete('/products/{id}', 'deleteProduct')->name('admin.products.delete');

        Route::get('/orders', 'orders')->name('admin.orders');
        Route::get('/orders/{id}', 'showOrder')->name('admin.orders.show');
        Route::put('/orders/{id}/status', 'updateOrderStatus')->name('admin.orders.status');
        Route::get('/reports', 'reports')->name('admin.reports');
    });
});

// Seller
Route::prefix('seller')->middleware(['auth', 'seller'])->group(function () {
    Route::controller(SellerController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('seller.dashboard');
        Route::get('/products', 'products')->name('seller.products');
        Route::get('/products/create', 'createProduct')->name('seller.products.create');
        Route::post('/products', 'storeProduct')->name('seller.products.store');
        Route::get('/products/{id}/edit', 'editProduct')->name('seller.products.edit');
        Route::put('/products/{id}', 'updateProduct')->name('seller.products.update');
        Route::delete('/products/{id}', 'deleteProduct')->name('seller.products.delete');
        Route::get('/orders', 'orders')->name('seller.orders');
        Route::get('/orders/{id}', 'showOrder')->name('seller.orders.show');
    });
});

// Contact & Support
Route::controller(ContactController::class)->group(function () {
    Route::get('/contact', 'show')->name('contact.show');
    Route::post('/contact', 'send')->name('contact.send');
});

Route::view('/support/shipping', 'support.shipping')->name('support.shipping');
Route::view('/support/returns', 'support.returns')->name('support.returns');
Route::view('/support/faqs', 'support.faqs')->name('support.faqs');

