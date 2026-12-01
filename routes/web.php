<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AccountSettingsController;
use Illuminate\Support\Facades\Auth;

// Halaman utama
Route::get('/', function () {
    if (Auth::check()) {
        $dashboard = match (Auth::user()->role) {
            'admin' => 'admin.dashboard',
            'kasir' => 'kasir.dashboard',
            'pelanggan' => 'pelanggan.dashboard',
            default => null,
        };

        if ($dashboard) {
            return redirect()->route($dashboard);
        }

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    return redirect()->route('login');
});

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1');

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])
        ->name('google.redirect');

    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])
        ->name('google.callback');

    Route::get('/registrasi', [CustomerController::class, 'register'])
        ->name('register');
    Route::post('/registrasi', [CustomerController::class, 'storeRegistration'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/pengaturan', [AccountSettingsController::class, 'edit'])->name('account.settings');
    Route::patch('/pengaturan', [AccountSettingsController::class, 'update'])->name('account.settings.update');
});

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
        Route::put('/services/{layanan}', [AdminController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{layanan}', [AdminController::class, 'deleteService'])->name('services.delete');
    });

// Dashboard Kasir
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/dashboard', [CashierController::class, 'dashboard'])
            ->name('dashboard');
        Route::post('/orders', [CashierController::class, 'storeOrder'])->name('orders.store');
        Route::patch('/orders/{pesanan}/weight', [CashierController::class, 'updateWeight'])->name('orders.weight');
        Route::post('/customers', [CashierController::class, 'storeCustomer'])->name('customers.store');
        Route::patch('/orders/{pesanan}/status', [CashierController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{pesanan}/payments', [CashierController::class, 'processPayment'])->name('payments.store');
        Route::patch('/customers/{pelanggan}', [CashierController::class, 'updateCustomer'])->name('customers.update');
    });

// Dashboard Pelanggan
Route::middleware(['auth', 'role:pelanggan'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])
            ->name('dashboard');
        Route::post('/orders', [CustomerController::class, 'storeOrder'])->name('orders.store');
        Route::patch('/profile', [CustomerController::class, 'updateProfile'])->name('profile.update');
    });
