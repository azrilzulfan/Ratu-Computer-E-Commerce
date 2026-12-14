<?php

use Illuminate\Support\Facades\Route;

// Controller Auth
use App\Http\Controllers\AuthController;

// Controller Admin
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\AdminTransaksiController;

// Controller User (Pelanggan)
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananPelangganController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UlasanController;

// Controller Public
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DetailProdukController;


// Route Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Produk
    Route::resource('produk', ProdukController::class);
    Route::get('produk-export', [ProdukController::class, 'exportExcel'])->name('produk.export');
    Route::post('produk-import', [ProdukController::class, 'importExcel'])->name('produk.import');
    Route::get('produk/export/pdf', [ProdukController::class, 'exportPdf'])->name('produk.export.pdf');
    // Kategori
    Route::resource('kategori', KategoriController::class);
    Route::get('kategori-export', [KategoriController::class, 'exportExcel'])->name('kategori.export');
    Route::post('kategori-import', [KategoriController::class, 'importExcel'])->name('kategori.import');
    Route::get('kategori/export/pdf', [KategoriController::class, 'exportPdf'])->name('kategori.export.pdf');
    // Cabang
    Route::resource('cabang', CabangController::class);
    Route::get('cabang-export', [CabangController::class, 'exportExcel'])->name('cabang.export');
    Route::post('cabang-import', [CabangController::class, 'importExcel'])->name('cabang.import');
    Route::get('cabang/export/pdf', [CabangController::class, 'exportPdf'])->name('cabang.export.pdf');
    // Transaksi Pesanan
    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/{id}/konfirmasi', [AdminTransaksiController::class, 'konfirmasi'])->name('transaksi.konfirmasi');
    Route::get('transaksi/export/pdf', [AdminTransaksiController::class, 'exportPdf'])->name('transaksi.export.pdf');
});

// Route User (Pelanggan)
Route::middleware(['auth', 'role:user'])->group(function () {
    // Keranjang
    Route::post('/keranjang/tambah/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::delete('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::patch('/keranjang/update/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
    // Checkout-Pembayaran
    Route::post('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
    Route::get('/pesanan-saya', [PesananPelangganController::class, 'index'])->name('pesanan.pelanggan');
    Route::get('/pembayaran/{pesanan_id}', [PembayaranController::class, 'instruksi'])->name('pembayaran.instruksi');
    Route::post('/upload-bukti/{id}', [TransaksiController::class, 'uploadBukti'])->name('upload.bukti');
    // Ulasan
    Route::post('/ulasan/store', [UlasanController::class, 'store'])->name('ulasan.store');
    // Profil
    Route::get('/profil', [AuthController::class, 'showProfile'])->name('profile.show');
    Route::post('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profil/password', [AuthController::class, 'updatePassword'])->name('profile.password');
});

// Route Public
Route::get('/tes', function () {
    return view('tes');
});

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/tentang-kami', function () {
    return view('pages.about-us');
})->name('about.us');
Route::get('/kontak', function () {
    return view('pages.contact');
})->name('contact');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/{slug}', [DetailProdukController::class, 'index'])->name('detail.produk');
