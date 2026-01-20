<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserListController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// User routes (accessible to both admin and regular users)
Route::middleware(['auth'])->group(function () {
    Route::get('/users', [UserListController::class, 'index'])->name('users.index');
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    // User management routes
    Route::resource('users', UserController::class);
});

