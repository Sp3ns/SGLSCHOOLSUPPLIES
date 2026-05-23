<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SGL School Supplies POS
|--------------------------------------------------------------------------
*/

// Redirect home to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ── Authenticated Routes ─────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    //stock in

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── POS (Point of Sale) ──────────────────────────────────────────
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/receipt/{id}', [POSController::class, 'receipt'])->name('pos.receipt');
    Route::get('/pos/history', [POSController::class, 'history'])->name('pos.history');
    Route::get('/pos/transaction/{id}', [POSController::class, 'show'])->name('pos.show');

    // ── Inventory (Products) ─────────────────────────────────────────
    Route::resource('inventory', ProductController::class)
        ->parameters(['inventory' => 'product']);

    // ── Categories ───────────────────────────────────────────────────
    Route::resource('categories', CategoryController::class);

    // ── Suppliers ────────────────────────────────────────────────────
    Route::resource('suppliers', SupplierController::class);

    // ── Stock In (Independent Module) ────────────────────────────────
    Route::get('/stock-in', [StockInController::class, 'index'])->name('stock-in.index');
    Route::post('/stock-in', [StockInController::class, 'store'])->name('stock-in.store');
    Route::get('/stock-in/group/{stockGroup}', [StockInController::class, 'showGroup'])->name('stock-in.group.show');

    // ── Stock Out (Independent Module) ───────────────────────────────
    Route::get('/stock-out', [StockOutController::class, 'index'])->name('stock-out.index');
    Route::post('/stock-out', [StockOutController::class, 'store'])->name('stock-out.store');
    Route::get('/stock-out/group/{stockGroup}', [StockOutController::class, 'showGroup'])->name('stock-out.group.show');

    // ── Reports ──────────────────────────────────────────────────────
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/low-stock', [ReportController::class, 'lowStock'])->name('reports.low_stock');
    Route::get('/reports/daily-sales', [ReportController::class, 'dailySales'])->name('reports.daily_sales');
    Route::get('/reports/best-selling', [ReportController::class, 'bestSelling'])->name('reports.best_selling');

    // ── Admin Only Routes ────────────────────────────────────────────
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });

    // ── Profile ──────────────────────────────────────────────────────
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
