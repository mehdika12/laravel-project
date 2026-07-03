<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesController;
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

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('customers.index');
    });

    Route::resource('customers', CustomerController::class)->only(['index', 'show', 'create', 'store']);
    Route::resource('products', ProductController::class)->only(['index', 'show', 'create', 'store']);
    Route::resource('sales', SalesController::class)->only(['index', 'show']);
});

require __DIR__.'/auth.php';
