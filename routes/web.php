<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Trang chủ hiển thị form đăng nhập
Route::get('/', function () {
    return view('login');
})->name('login');

// Routes xử lý đăng nhập Social (Bắt buộc có {provider} và /redirect)
Route::get('/auth/{provider}/redirect', [AuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [AuthController::class, 'callback'])->name('social.callback');

// Routes bảo vệ: Chỉ user đã đăng nhập mới vào được
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});