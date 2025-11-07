<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::group(['prefix' => 'auth'], function () {
    Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});

// Application Routes (Protected)
Route::group(['prefix' => 'app', 'middleware' => 'check.auth'], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('app.home');
    Route::get('/transactions/{transaction_id}', [HomeController::class, 'transactionDetail'])->name('app.transactions.detail');
});

// Default Route
Route::get('/', function () {
    return redirect()->route('app.home');
});