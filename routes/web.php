<?php

use App\Models\Review;
use App\Models\Layanan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\LayananController;

// Landing page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users');
    Route::get('/admin/users/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
    // layanan
    Route::resource('layanans', LayananController::class);

    // Orders
    Route::resource('/admin/orders', OrderController::class);

     Route::get('/reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// User routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/layanan', [App\Http\Controllers\LayananController::class, 'index'])->name('layanan.index');
    Route::get('/layanan/{layanan}', [App\Http\Controllers\LayananController::class, 'show'])->name('layanan.show');
});


// Breeze auth routes (login, register, forgot password, etc.)
require __DIR__.'/auth.php';
