<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\indexController;
use App\Http\Controllers\reviewsController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\successController;
use App\Http\Controllers\DashboardController;
// use App\Http\Controllers\RegisterController;

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', [indexController::class, 'index'])->name('home');
Route::get('/index', fn () => redirect()->route('home'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::get('/search', [indexController::class, 'search'])->name('products.search');
Route::get('/shop', [indexController::class, 'shop'])->name('shop.index');

Route::get('/product/{id}', [indexController::class, 'show'])->name('product.show');


Route::post('/reviews', [reviewsController::class, 'store'])->name('reviews.store');


Route::post('/cart/add/{product}', [CartController::class,'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/chackout', [CheckoutController::class, 'index'])->name('chackout.index');
Route::post('/chackout', [CheckoutController::class, 'placeOrder'])->name('chackout.placeOrder');



Route::get('/order/success/{order}', [successController::class, 'success'])->name('order.success');



// Route::get('/Dashboard', [OrderController::class, 'index'])->name('Dashboard');



Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [OrderController::class, 'index'])->name('Dashbord');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/categories', [OrderController::class, 'showCategories'])->name('categories.index');
    Route::post('/categories', [OrderController::class, 'createCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [OrderController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/products', [OrderController::class, 'showProducts'])->name('products.index');
    Route::post('/products', [OrderController::class, 'createProduct'])->name('products.store');
    Route::delete('/products/{product}', [OrderController::class, 'destroyProduct'])->name('products.destroy');

    Route::get('/users', [OrderController::class, 'showUsers'])->name('users.index');
    Route::get('/reviews', [OrderController::class, 'showReviews'])->name('reviews.index');
});


Auth::routes();
