<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MethodPaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TopUpController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\TransactionController;

// User Routes
use App\Http\Controllers\User\AuthController as UserAuthController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\TransactionController as UserTransactionController;
use App\Http\Controllers\User\BuyadsController;
use App\Http\Controllers\User\TopupController as UserTopupController;
use App\Http\Controllers\User\SettingController as UserSettingController;
use App\Http\Controllers\User\AdsAccountController;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Method Payment Routes
    Route::resource('method-payment', MethodPaymentController::class);

    // Product Routes
    Route::resource('product', ProductController::class);

    // Top Up Routes
    // Route khusus harus didefinisikan SEBELUM resource route
    Route::get('top-up/laporan', [TopUpController::class, 'laporan'])->name('top-up.laporan');
    Route::get('top-up/laporan/export-excel', [TopUpController::class, 'exportExcel'])->name('top-up.laporan.export-excel');
    Route::get('top-up/laporan/export-pdf', [TopUpController::class, 'exportPdf'])->name('top-up.laporan.export-pdf');
    Route::post('top-up/{topUp}/validate', [TopUpController::class, 'validateTopUp'])->name('top-up.validate');
    Route::post('top-up/{topUp}/unvalidate', [TopUpController::class, 'unvalidateTopUp'])->name('top-up.unvalidate');
    Route::resource('top-up', TopUpController::class);

    // Users Routes
    Route::resource('users', UsersController::class);

    // Transaction Routes
    Route::get('transaction', [TransactionController::class, 'index'])->name('transaction.index');
    Route::get('transaction/{order}', [TransactionController::class, 'show'])->name('transaction.show');
});



// User Auth Routes (Public - tidak perlu middleware auth)
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/register', [UserAuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::get('/login', [UserAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserAuthController::class, 'login']);
});

// User Protected Routes (Menggunakan middleware 'user' untuk membedakan admin dan user)
Route::prefix('user')->middleware('user')->name('user.')->group(function () {
    Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

    // Dashboard Routes (Protected)
    // Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/home', [UserDashboardController::class, 'home'])->name('home');
    Route::get('/account', [UserDashboardController::class, 'account'])->name('account');
    Route::get('/setting', [UserSettingController::class, 'index'])->name('setting');
    Route::put('/setting', [UserSettingController::class, 'update'])->name('setting.update');
    // });

    // Top Up Routes
    Route::prefix('topup')->name('topup.')->group(function () {
        Route::get('/', [UserTopupController::class, 'index'])->name('index');
        Route::get('/create', [UserTopupController::class, 'create'])->name('create');
        Route::post('/store', [UserTopupController::class, 'store'])->name('store');
        Route::get('/payment/{id}', [UserTopupController::class, 'payment'])->name('payment');
        Route::post('/upload-proof/{id}', [UserTopupController::class, 'uploadProof'])->name('upload-proof');
    });

    // Buy Ads Routes
    Route::prefix('buyads')->name('buyads.')->group(function () {
        Route::get('/', [BuyadsController::class, 'index'])->name('index');
        Route::post('/order', [BuyadsController::class, 'store'])->name('order.store');
    });

    // Transaction Routes
    Route::prefix('transaction')->name('transaction.')->group(function () {
        Route::get('/', [UserTransactionController::class, 'index'])->name('index');
        Route::get('/detail/{order}', [UserTransactionController::class, 'show'])->name('show');
        Route::post('/pay/{order}', [UserTransactionController::class, 'pay'])->name('pay');
        Route::get('/download-proof/{order}', [UserTransactionController::class, 'downloadProof'])->name('download-proof');
    });

    // Ads Account Routes
    Route::prefix('adsaccount')->name('adsaccount.')->group(function () {
        Route::get('/', [AdsAccountController::class, 'index'])->name('index');
        Route::get('/upload/{order}', [AdsAccountController::class, 'upload'])->name('upload');
        Route::post('/upload/{order}', [AdsAccountController::class, 'store'])->name('store');
    });
});
