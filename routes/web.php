<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Aksi Pengguna: Ajukan Reservasi Lab
    Route::post('/reservasi/store', [DashboardController::class, 'storeReservasi'])->name('reservasi.store');

    // Aksi Admin: Setujui/Tolak Reservasi, Ubah Status Lab, & Kelola User
    Route::post('/admin/reservasi/{index}/status', [DashboardController::class, 'updateStatusReservasi'])->name('admin.reservasi.status');
    Route::post('/admin/lab/{index}/toggle', [DashboardController::class, 'toggleLabStatus'])->name('admin.lab.toggle');
    Route::get('/admin/users', [DashboardController::class, 'users'])->name('admin.users');
    Route::post('/admin/users', [DashboardController::class, 'storeUser'])->name('admin.users.store');
    Route::delete('/admin/users/{id}', [DashboardController::class, 'destroyUser'])->name('admin.users.destroy');
});

