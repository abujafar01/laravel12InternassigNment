<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Frontend\ProductController as FrontProduct;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [FrontProduct::class,'index'])->name('home');
Route::get('/product/{slug}', [FrontProduct::class,'show'])->name('product.show');


// Auth routes (Breeze/Inertia) are already registered by Breeze


// Cart & checkout (frontend)
// Route::post('/cart/add', [CartController::class,'add'])->name('cart.add');
// Route::get('/cart', [CartController::class,'index'])->name('cart.index');
// Route::post('/add-to-cart', [CartController::class, 'add'])->name('cart.add');
// Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
// Route::post('/checkout', [CheckoutController::class,'process'])->middleware('auth')->name('checkout.process');
// Route::get('/dashboard/purchases', [\App\Http\Controllers\User\PurchaseController::class,'index'])->middleware('auth')->name('user.purchases');


// Products page (GET)
Route::get('/products', [ProductController::class, 'index'])->name('products');

// Add to Cart (POST)
Route::post('/add-to-cart', [CartController::class, 'add'])->name('cart.add');

// Cart page
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');


// Admin routes (Inertia) - prefix and middleware
Route::prefix('admin')->middleware(['auth','is_admin'])->group(function(){
Route::get('/', [AdminDashboard::class,'index'])->name('admin.dashboard');
Route::resource('categories', AdminCategory::class);
Route::resource('products', AdminProduct::class);
Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class,'index'])->name('admin.orders.index');
});


Route::resource('categories', Admin\CategoryController::class);
// Route::resource('products', Admin\ProductController::class);
Route::get('roles', [Admin\RoleController::class,'index'])->name('roles.index');
Route::post('roles', [Admin\RoleController::class,'store'])->name('roles.store');
Route::post('roles/{role}/permissions', [Admin\RoleController::class,'syncPermissions'])->name('roles.permissions.sync');
Route::post('roles/assign-user', [Admin\RoleController::class,'assignRoleToUser'])->name('roles.assign.user');



Route::post('/cart/add', [CartController::class,'add'])->name('cart.add');
Route::get('/cart', [CartController::class,'index'])->name('cart.index');
Route::post('/cart/update', [CartController::class,'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class,'remove'])->name('cart.remove');


Route::post('/checkout', [CheckoutController::class,'process'])
->middleware('auth')
->name('checkout.process');


Route::get('/dashboard/purchases', [\App\Http\Controllers\User\PurchaseController::class,'index'])
->middleware('auth')
->name('user.purchases');





Route::prefix('admin')->middleware(['auth','is_admin'])->group(function(){
    Route::get('orders', [OrderController::class,'index'])->name('admin.orders.index');
    Route::get('orders/{order}', [OrderController::class,'show'])->name('admin.orders.show');
    Route::post('orders/{order}/status', [OrderController::class,'updateStatus'])->name('admin.orders.status');
    // Invoice download (opens PDF)
    Route::get('orders/{order}/invoice', [OrderController::class,'invoice'])->name('admin.orders.invoice');
});


// login

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home Page
Route::get('/', function () {
    return view('frontend.home');   // তুমি নিজের Home page অনুযায়ী পরিবর্তন করতে পারো
});

// Products Page
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Cart Page (Logged-in user only)
Route::middleware('auth')->group(function () {

    // Cart show
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // Logout (Default Laravel Breeze/Auth)
    Route::post('/logout', function () {
        auth()->logout();
        return redirect('/');
    })->name('logout');

});

// Authentication (Laravel Breeze / Auth থেকে auto আসে)
// require __DIR__ . '/auth.php';


// Login Form
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    return view('auth.login');
})->name('login');

// Register Form
Route::get('/register', function () {
    return view('auth.register');
})->name('register');


// Forgot Password Routes
Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');




// Login Routes
// Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [LoginController::class, 'login']);

//logout
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');




// Register Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
