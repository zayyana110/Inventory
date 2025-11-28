<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutstockController;
use App\Http\Controllers\InStockController;
use App\Http\Controllers\StockCheckController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\ScanController;


// =========================
// Authentication Routes
// =========================
Route::redirect('/', '/login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =========================
// Protected Routes
// =========================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // =========================
    // Admin Routes (CRUD + Reports + Labels)
    // =========================
    Route::middleware('role:admin')->group(function () {

        // CRUD
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);

        // Reports
        Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportsController::class, 'export'])->name('reports.export');

        // Labeling
        Route::get('/labels/{id}', [LabelController::class, 'show'])->name('labels.show');
        Route::get('/labels', [LabelController::class, 'printAll'])->name('labels.print');
        Route::get('/labels/export', [LabelController::class, 'exportPdf'])->name('labels.export');

        // Run storage:link
        Route::post('/admin/storage-link', function () {
            Artisan::call('storage:link');
            return redirect()->back()->with('success', 'storage:link executed');
        })->name('admin.storage.link');
    });


    // =========================
    // Cashier Routes (Outstock)
    // =========================
    Route::middleware('role:cashier')->group(function () {
        Route::get('/outstock/create', [OutstockController::class, 'create'])->name('outstock.create');
        Route::post('/outstock', [OutstockController::class, 'store'])->name('outstock.store');
        Route::get('/outstock/success', [OutstockController::class, 'success'])->name('outstock.success');
    });


    // =========================
    // Instock (Cashier + Gudang)
    // =========================
    Route::middleware('role:cashier,gudang')->group(function () {
        Route::get('/instock/create', [InStockController::class, 'create'])->name('instock.create');
        Route::post('/instock', [InStockController::class, 'store'])->name('instock.store');
        Route::get('/instock/success', [InStockController::class, 'success'])->name('instock.success');
    });


    // =========================
    // Stock Check (Gudang + Admin)
    // =========================
    Route::middleware('role:gudang,admin')->group(function () {
        Route::get('/stock/check', [StockCheckController::class, 'index'])->name('stock.check');
    });


    // =========================
    // Scanning (Cashier + Gudang + Admin)
    // =========================
    Route::middleware('role:cashier,gudang,admin')->group(function () {
        Route::get('/transactions/scan', [ScanController::class, 'index'])->name('transactions.scan');
        Route::get('/api/products/scan', [ScanController::class, 'searchByCode'])->name('api.products.scan');
    });
});
