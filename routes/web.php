<?php

use App\Http\Controllers\BarberController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

Route::get('/', fn () => redirect()->route('home'));

Auth::routes();

// Semua halaman di bawah ini wajib login
Route::middleware(Authenticate::class)->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    // Admin dan kasir boleh melihat daftar layanan dan barber
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/barbers', [BarberController::class, 'index'])->name('barbers.index');

    // Hanya admin yang boleh mengelola data master
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::resource('services', ServiceController::class)->except(['index', 'show']);
        Route::resource('barbers', BarberController::class)->except(['index', 'show']);
        Route::resource('customers', CustomerController::class)->except(['index', 'show']);
        Route::patch('/barbers/{barber}/toggle', [BarberController::class, 'toggle'])->name('barbers.toggle');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});
