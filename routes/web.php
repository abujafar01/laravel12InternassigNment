<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;



Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);

//cart and checkout and order

Route::get('/cart', [CartController::class,'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class,'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class,'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class,'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class,'index'])->name('checkout.index');
Route::post('/checkout/place-order', [CheckoutController::class,'placeOrder'])->name('checkout.placeOrder');

Route::get('/order-success/{id}', [OrderController::class,'success'])->name('order.success');

//admin



Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('/orders/{id}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');
});


//Admin Product

use App\Http\Controllers\Admin\ProductController as AdminProductController;


Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
Route::resource('products', AdminProductController::class);
});


//Admin Dashboard

use App\Http\Controllers\Admin\DashboardController;


Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function(){
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

//Froentend  ShopSystem

use App\Http\Controllers\ShopController;


Route::get('/', [ShopController::class,'index'])->name('shop.index');
Route::get('/category/{slug}', [ShopController::class,'category'])->name('shop.category');
Route::get('/product/{slug}', [ShopController::class,'product'])->name('shop.product');



//payment Integration
use App\Http\Controllers\User\ProfileController;


Route::middleware(['auth'])->group(function(){
Route::get('/my-account', [ProfileController::class,'index'])->name('user.profile');
Route::get('/my-orders', [ProfileController::class,'orders'])->name('user.orders');
Route::get('/my-orders/{id}', [ProfileController::class,'orderShow'])->name('user.orders.show');
});


//login


use App\Http\Controllers\Auth\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//Register

use App\Http\Controllers\Auth\RegisterController;

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

