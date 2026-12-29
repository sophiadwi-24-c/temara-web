<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CounselingController;
use App\Http\Controllers\AdminController;

// Halaman Awal Login / Register
Route::get('/', [AuthController::class, 'showAuth'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Wajib Login
Route::middleware('auth')->group(function () {
    // Dashboard Mahasiswa Temara
    Route::get('/dashboard', [CounselingController::class, 'index'])->name('counseling.index');
    Route::post('/send-message', [CounselingController::class, 'sendMessage'])->name('counseling.send');
    Route::post('/clear-chat', [CounselingController::class, 'clearChat'])->name('counseling.clear');
    Route::post('/booking', [CounselingController::class, 'storeBooking'])->name('counseling.booking.store');
    Route::delete('/booking/{id}', [CounselingController::class, 'cancelBooking'])->name('counseling.booking.cancel');
    Route::post('/mood', [CounselingController::class, 'storeMood'])->name('counseling.mood.store');

    // Dashboard Khusus Admin Temara
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/booking/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.booking.status');
    Route::delete('/admin/booking/{id}', [AdminController::class, 'deleteBooking'])->name('admin.booking.delete');
    Route::patch('/admin/users/{id}/role', [AdminController::class, 'toggleUserRole'])->name('admin.users.role');
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
});