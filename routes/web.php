<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MinumanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('user.role')->group(function() {
    Route::resource('customers',UserController::class);
    Route::resource('category',CategoryController::class);
    Route::resource('minuman',MinumanController::class);
});

Route::get('/landing', [LandingController::class, 'index'])->name('landing.index');
Route::post('/order/make', [OrderController::class, 'makeOrder'])->name('order.make')->middleware('auth');
Route::get('/orders', [OrderController::class, 'getOrders'])->name('orders.list')->middleware('auth');

