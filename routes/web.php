<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', [HomeController::class, 'index']);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('users', UserController::class)
    ->except(['create', 'store', 'show'])
    ->middleware('admin');

Route::resource('categories',CategoryController::class)->except([
    'index',
    'show'
])->middleware('admin');
Route::resource('categories',CategoryController::class)->only([
    'index',
    'show'
]);

Route::resource('products',ProductController::class)->except([
    'index',
    'show'
])->middleware('admin');
Route::resource('products',ProductController::class)->only([
    'index',
    'show'
]);

Route::middleware('auth')->group(function() {
    Route::resource('orders',OrderController::class)->except([
        'create',
        'edit',
        'update',
        'destroy'
    ]);
    Route::put('orders/{order}/cancel',[OrderController::class,'cancel'])->name('orders.cancel');
});

Route::put('orders/{order}/update-status',[OrderController::class,'updateStatus'])->name('orders.updateStatus')->middleware('admin');
Route::post('/cart/add/{product}', [CartController::class, 'addToCart'])
    ->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');
Route::post('/cart/remove/{product}', [CartController::class, 'removeFromCart'])
    ->name('cart.remove');
Route::put('/cart/update-quantity/{product}', [CartController::class, 'updateQuantity'])
    ->name('cart.updateQuantity');  


require __DIR__ . '/auth.php';
