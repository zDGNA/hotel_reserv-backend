<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PosController;

// ── Auth Admin ──────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // Guest only (belum login)
    Route::middleware('guest.admin')->group(function () {
        Route::get('login',  [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.post');
    });

    // Protected (wajib login sebagai admin/cashier)
    Route::middleware('auth.admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Kamar (hanya admin)
        Route::middleware('role.admin')->group(function () {
            Route::resource('rooms', RoomController::class);
            Route::patch('rooms/{room}/toggle-availability',
                [RoomController::class, 'toggleAvailability']
            )->name('rooms.toggle');

            // Manajemen User (hanya admin)
            Route::resource('users', UserController::class)->except(['show']);
        });

        // Manajemen Booking (admin & kasir)
        Route::get('bookings',                      [BookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{booking}',            [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking}/confirm',  [BookingController::class, 'confirm'])->name('bookings.confirm');
        Route::patch('bookings/{booking}/cancel',   [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::patch('bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');

        // Kasir / POS
        Route::get('pos',                    [PosController::class, 'index'])->name('pos.index');
        Route::get('pos/{booking}',          [PosController::class, 'show'])->name('pos.show');
        Route::post('pos/{booking}/payment', [PosController::class, 'processPayment'])->name('pos.payment');

        // Laporan & Transaksi
        Route::get('transactions',         [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('transactions/export',  [TransactionController::class, 'export'])->name('transactions.export');
    });
});

// Redirect root ke admin
Route::get('/', fn() => redirect()->route('admin.dashboard'));
