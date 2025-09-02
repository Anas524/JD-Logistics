<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('jd');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin-invoice', [AdminController::class, 'invoice']);
});

Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/user-account', [UserController::class, 'account']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

Route::get('/admin-dashboard', function () {
    return view('admin-dashboard');
})->middleware('auth');
