<?php
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\KatalogSembakoController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PembayaranController;

Route::get('/pembayaran', [PembayaranController::class, 'index'])
    ->name('pembayaran');

Route::post('/pembayaran/submit', [PembayaranController::class, 'store'])
    ->name('pembayaran.store');


// HALAMAN UMUM – pakai layouts.main
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/layanan', [PageController::class, 'layanan'])->name('layanan');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');

// AUTH + DASHBOARD – pakai layouts.admin
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('pages.dashboard');    // ini yang SB Admin
})->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::resource('kategori', CategoryController::class)->except(['show']);
    // nanti produk kita tambah di sini juga
    
});

Route::middleware('auth')->group(function () {
    Route::resource('produk', ProductController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('transaksi', TransactionController::class)->only(['index', 'show', 'store', 'update', 'destroy']);
});

Route::get('/layanan-sembako', [LayananSembakoController::class, 'index'])->name('layanan-sembako.index');

Route::get('/katalog-sembako', [KatalogSembakoController::class, 'index'])
    ->name('katalog.sembako');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/data', [CartController::class, 'data'])->name('cart.data');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
