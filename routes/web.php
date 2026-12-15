<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ShopSettingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/favicon.ico', function () {
    $logoPath = public_path('images/logo.png');

    if (file_exists($logoPath)) {
        return response()->file($logoPath, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    abort(404);
});

Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Lupa Password
    Route::get('/lupa-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
    

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Route khusus Kapster
    Route::middleware('role:kapster')->group(function () {
        Route::get('/transaksi-saya', [TransactionController::class, 'myTransactions'])->name('transactions.my');
    });

    // Route Pencatatan Transaksi & Cetak Struk (Kapster, Owner, Admin)
    Route::middleware('role:kapster,owner,admin')->group(function () {
        Route::get('/transaksi/tambah', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('/transaksi/{transaction}/struk', [TransactionController::class, 'receipt'])->name('transactions.receipt');
    });

    // Route Data Master Layanan, Pelanggan & Riwayat Transaksi (Owner & Admin)
    Route::middleware('role:owner,admin')->group(function () {
        Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/layanan/kategori', [ServiceController::class, 'storeCategory'])->name('services.categories.store');
        Route::post('/layanan', [ServiceController::class, 'store'])->name('services.store');
        Route::put('/layanan/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/layanan/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        Route::get('/pelanggan', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/pelanggan', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/pelanggan/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::put('/pelanggan/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/pelanggan/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
        Route::delete('/transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    });

    // Route khusus Owner
    Route::middleware('role:owner')->group(function () {
        Route::get('/kapster', [BarberController::class, 'index'])->name('barbers.index');
        Route::post('/kapster', [BarberController::class, 'store'])->name('barbers.store');
        Route::get('/kapster/{barber}', [BarberController::class, 'show'])->name('barbers.show');
        Route::put('/kapster/{barber}', [BarberController::class, 'update'])->name('barbers.update');

        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export');

        Route::get('/pengeluaran', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/pengeluaran', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::put('/pengeluaran/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
        Route::delete('/pengeluaran/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/pengaturan', [ShopSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [ShopSettingController::class, 'update'])->name('settings.update');
    });
});