<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\TransactionExportController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\CartController;
use App\Http\Controllers\Public\CatalogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// 1. ROUTE PUBLIK
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/explore', [CatalogController::class, 'index'])->name('explore');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('products.show');
Route::post('/midtrans/notification', [MidtransController::class, 'notification'])
    ->name('midtrans.notification');

// 2. AUTH ROUTES
require __DIR__.'/auth.php';

// 3. ROUTE TERPROTEKSI (Harus Login)
Route::middleware(['auth'])->group(function () {

    // Redirection Dashboard berdasarkan Role (Admin & Super Admin)
    Route::get('/dashboard', function () {
        if (in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    })->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Keranjang Belanja (Cart)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Riwayat Belanja User
    Route::get('/history', [TransactionController::class, 'userHistory'])->name('history.index');

    // 4. GROUP ROUTE KHUSUS ADMIN & SUPER ADMIN
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['admin'])
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', [InventoryController::class, 'dashboard'])->name('dashboard');

            // CRUD Stok / Inventaris & Kategori Produk
            Route::resource('inventory', InventoryController::class);
            Route::resource('categories', CategoryController::class);

            // Laporan & Manajemen Transaksi
            Route::get('reports', [TransactionController::class, 'report'])->name('reports');
            Route::get('reports/export/{format}', TransactionExportController::class)
                ->whereIn('format', ['csv', 'xlsx'])
                ->name('reports.export');
            Route::post('transactions/sync-pending', [TransactionController::class, 'syncPendingTransactions'])
                ->name('transactions.syncPending');
            Route::patch('transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])
                ->name('transactions.updateStatus');

            // Manajemen Akun Admin (Khusus Super Admin)
            Route::resource('users', AdminUserController::class)
                ->only(['index', 'store', 'update', 'destroy']);
        });

    // Midtrans Payment
    Route::post('/midtrans/token', [MidtransController::class, 'createTransaction'])
        ->name('midtrans.token');
    Route::post('/midtrans/retry/{transaction}', [MidtransController::class, 'retryPayment'])
        ->name('midtrans.retry');
});