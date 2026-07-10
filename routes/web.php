<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/artikel', [ArticleController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('artikel.show');

Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('produk.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('pesanan.history');
    })->name('dashboard');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
    
    Route::get('/checkout', [PesananController::class, 'checkout'])->name('checkout');
    Route::post('/bayar', [PesananController::class, 'store'])->name('pesanan.store');
    Route::get('/history-transaksi', [PesananController::class, 'history'])->name('pesanan.history');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', AdminProductController::class);
    Route::resource('pengguna', AdminUserController::class);
    
    Route::get('/transaksi', [PesananController::class, 'adminIndex'])->name('transaksi.index');
    Route::put('/transaksi/{id}/status', [PesananController::class, 'updateStatus'])->name('transaksi.status');
    
    Route::get('/artikel', function () {
        return redirect()->away('https://blog.overlord.my.id/wp-admin');
    })->name('artikel.manage');
    
    Route::get('/pengaturan', [DashboardController::class, 'settings'])->name('settings');
});

require __DIR__.'/auth.php';
