<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\StockMonitorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\UserActivityController;
use App\Http\Controllers\ProductAttributeController;
use App\Http\Controllers\ProductImportExportController;
use App\Http\Controllers\AppSettingController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,manager,staff')->group(function () {
        Route::get('/stock-monitor', [StockMonitorController::class, 'index'])->name('stock-monitor.index');

        Route::resource('stock-in', StockInController::class);
        Route::resource('stock-out', StockOutController::class);

        Route::resource('stock-opnames', StockOpnameController::class)->only([
            'index', 'create', 'store', 'show'
        ]);
    });

    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');
        Route::get('/reports/stock-in', [ReportController::class, 'stockIn'])->name('reports.stock-in');
        Route::get('/reports/stock-out', [ReportController::class, 'stockOut'])->name('reports.stock-out');

        Route::get('/user-activities', [UserActivityController::class, 'index'])->name('user-activities.index');
        
        Route::resource('product-attributes', ProductAttributeController::class);
        Route::resource('products', ProductController::class)->except(['show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('users', UserController::class);

        Route::get('/products/import', [ProductImportExportController::class, 'showImportForm'])->name('products.import.form');
        Route::post('/products/import', [ProductImportExportController::class, 'import'])->name('products.import');
        Route::get('/products/export', [ProductImportExportController::class, 'export'])->name('products.export');
        Route::get('/products/export-template', [ProductImportExportController::class, 'template'])->name('products.export-template');

        Route::get('/settings', [AppSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AppSettingController::class, 'update'])->name('settings.update');
    });
});