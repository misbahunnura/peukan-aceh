<?php

use App\Http\Controllers\Admin\AppearanceController as AdminAppearanceController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StallController as AdminStallController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StallController;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik: boleh dilihat tanpa login ----------
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/lapak/{stall}', [StallController::class, 'show'])->name('stalls.show');

// Keranjang (tersimpan di sesi): pengunjung boleh mengisi, login baru diminta saat checkout
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
Route::put('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->name('cart.remove');

// ---------- Perlu login: mengubah data milik pengguna ----------
Route::middleware('auth')->group(function () {
    // Favorit
    Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorit/{product}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Checkout dan riwayat pesanan
    Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Ulasan produk
    Route::post('/produk/{product}/ulasan', [ReviewController::class, 'store'])->middleware('throttle:20,1')->name('reviews.store');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Profil
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/sandi', [ProfileController::class, 'updatePassword'])->middleware('throttle:5,1')->name('profile.password');
});

// ---------- Login ----------
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'show'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

    Route::get('/daftar', [RegisterController::class, 'show'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
});
Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ---------- Admin ----------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::resource('produk', AdminProductController::class)->parameters(['produk' => 'product'])->except('show');
    Route::resource('lapak', AdminStallController::class)->parameters(['lapak' => 'stall'])->except('show');
    Route::resource('kategori', AdminCategoryController::class)->parameters(['kategori' => 'category'])->except('show');

    Route::get('pesanan', [AdminOrderController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{order}', [AdminOrderController::class, 'show'])->name('pesanan.show');
    Route::put('pesanan/{order}', [AdminOrderController::class, 'update'])->name('pesanan.update');

    Route::get('tampilan', [AdminAppearanceController::class, 'edit'])->name('tampilan.edit');
    Route::put('tampilan', [AdminAppearanceController::class, 'update'])->name('tampilan.update');
});

// ---------- Alamat tidak dikenal: tetap lewat grup web supaya sesi (status login) terbaca di halaman 404 ----------
Route::fallback(fn () => abort(404));
