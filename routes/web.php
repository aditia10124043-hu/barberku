<?php

use App\Http\Controllers\BarberController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('home'));

Auth::routes(['register' => false]);

Route::middleware(Authenticate::class)->group(function () {
    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    // Riwayat transaksi harus berada sebelum route parameter transaksi.
    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transactions/create', [TransactionController::class, 'create'])
        ->name('transactions.create');

    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])
        ->name('transactions.show');

    Route::get('/services', [ServiceController::class, 'index'])
        ->name('services.index');

    Route::get('/barbers', [BarberController::class, 'index'])
        ->name('barbers.index');

    // Hak akses khusus admin.
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::patch('/transactions/{transaction}/cancel', [
            TransactionController::class,
            'cancel',
        ])->name('transactions.cancel');

        Route::resource('services', ServiceController::class)
            ->except(['index', 'show']);

        Route::resource('barbers', BarberController::class)
            ->except(['index', 'show']);

        Route::resource('customers', CustomerController::class)
            ->except(['index', 'show']);

        Route::patch('/barbers/{barber}/toggle', [
            BarberController::class,
            'toggle',
        ])->name('barbers.toggle');
    });
});