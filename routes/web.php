<?php

use App\Http\Controllers\{
    HomeController, CatalogController, CartController,
    CheckoutController, HistoryController, ProfileController
};
use App\Http\Controllers\Admin\{
    DashboardController, ProductController as AdminProductController, OrderController
};
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE PUBLIK (Bisa diakses tanpa login)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog');
Route::get('/produk/{product}', [CatalogController::class, 'show'])->name('produk.show');

// ==========================================
// RUTE PELANGGAN (Wajib Login)
// ==========================================
Route::middleware('auth')->group(function () {
    // Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');
    Route::delete('/keranjang/{item}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Riwayat & Ulasan
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history.index');
    Route::post('/pesanan/{order}/bayar', [HistoryController::class, 'pay'])->name('history.pay');
    Route::post('/ulasan/{order}/{product}', [HistoryController::class, 'reviewStore'])->name('review.store');
    Route::delete('/ulasan/{review}', [HistoryController::class, 'reviewDestroy'])->name('review.destroy');

    // Profil & Alamat
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profil/hapus', [ProfileController::class, 'destroyAccount'])->name('profile.destroy_account');
    Route::post('/profil/alamat', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::patch('/profil/alamat/{address}/utama', [ProfileController::class, 'setPrimary'])->name('profile.address.primary');
    Route::delete('/profil/alamat/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.address.destroy');
});

// ==========================================
// RUTE ADMIN (Wajib Login & Role Admin)
// ==========================================
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', AdminProductController::class); // Otomatis buat route index, create, store, edit, update, destroy
    Route::get('/pesanan', [OrderController::class, 'index'])->name('pesanan.index');
    Route::patch('/pesanan/{order}/lunas', [OrderController::class, 'markPaid'])->name('pesanan.lunas');
});

require __DIR__.'/auth.php';
