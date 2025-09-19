<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\CategoryController;
/*
|--------------------------------------------------------------------------
| Dashboard & Contact
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/Home', [ProductController::class, 'home'])->name('home');
Route::get('/Product', [ProductController::class, 'shop'])->name('products.shop');
Route::get('/products/filter', [ProductController::class, 'filter'])->name('products.filter');
Route::get('/categories/{id}', [ProductController::class, 'byCategory'])->name('categories.products');
Route::get('/Addtocard', function () {
    return view('Addtocard');
});

/*
|--------------------------------------------------------------------------
| Checkout
|--------------------------------------------------------------------------
*/
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/submit', [CheckoutController::class, 'submit'])->name('checkout.submit');

/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Orders
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');

    // User Info
    Route::get('/user/info', [UserController::class, 'info'])->name('user.info');
    Route::post('/user/info/update', [UserController::class, 'update'])->name('user.update');
    
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('Admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('trangchu');

    // Products Manager (danh sách)
    Route::get('/ManagerProduct', [AdminController::class, 'index'])->name('products');

    // Orders
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::put('/orders/{id}/confirm', [AdminController::class, 'confirmOrder'])->name('orders.confirm');
    Route::put('/orders/{id}/cancel', [AdminController::class, 'cancelOrder'])->name('orders.cancel');

    // Users
Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroy'])->name('users.destroy');
    //Danh mục thể loại
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});


// Products CRUD (ngoài group Admin)
Route::get('/AddProduct', [AdminController::class, 'create'])->name('products.create');
Route::post('/AddProduct', [AdminController::class, 'store'])->name('products.store');
Route::get('/EditProduct/{id}', [AdminController::class, 'edit'])->name('products.edit');
Route::put('/EditProduct/{id}', [AdminController::class, 'update'])->name('products.update');
Route::delete('/DeleteProduct/{id}', [AdminController::class, 'destroy'])->name('products.destroy');

/*
|--------------------------------------------------------------------------
| Auth scaffolding (Breeze/Fortify)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

