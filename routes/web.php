<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');

Route::middleware('guest')->group(function () {
	Route::view('/login', 'auth.login')->name('login');
	Route::post('/login', [AuthController::class, 'login'])->name('login.store');
	Route::view('/register', 'auth.register')->name('register');
	Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});


Route::resource('products', ProductController::class)->only(['index', 'show']);

Route::middleware(['auth', 'admin'])->group(function () {
	Route::resource('products', ProductController::class)->except(['index', 'show']);
	Route::get('/admin/dashboard', DashboardController::class)->name('admin.dashboard');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
