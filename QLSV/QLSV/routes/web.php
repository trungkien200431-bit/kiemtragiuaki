<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LopHocController;

// Trang chủ -> chuyển đến login
Route::get('/', function () {
    return redirect()->route('login');
});

// ====== Bài 1: Đăng nhập & Đăng ký ======
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ====== Bài 2: Quản lý lớp học (CRUD) ======
Route::get('/lophoc', [LopHocController::class, 'index'])->name('lophoc.index');
Route::get('/lophoc/create', [LopHocController::class, 'create'])->name('lophoc.create');
Route::post('/lophoc', [LopHocController::class, 'store'])->name('lophoc.store');
Route::get('/lophoc/{id}/edit', [LopHocController::class, 'edit'])->name('lophoc.edit');
Route::put('/lophoc/{id}', [LopHocController::class, 'update'])->name('lophoc.update');
Route::delete('/lophoc/{id}', [LopHocController::class, 'destroy'])->name('lophoc.destroy');
