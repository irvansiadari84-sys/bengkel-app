<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\BarangMasukController;
use App\Http\Controllers\Admin\BarangKeluarController;
use App\Http\Controllers\Admin\StockOpnameController;
use App\Http\Controllers\Admin\StokBarangController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\KelolaAdminController;
use App\Http\Controllers\Owner\MonitoringController;
use App\Http\Controllers\Owner\LaporanController as OwnerLaporanController;
use App\Http\Controllers\Owner\RiwayatAktivitasController;

// Guest routes (belum login)
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Auth routes (sudah login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Barang (CRUD)
    Route::resource('barang', BarangController::class);
    
    // Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    
    // Supplier
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/supplier/create', [SupplierController::class, 'create'])->name('supplier.create'); // <-- TAMBAHKAN INI
    Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
    Route::put('/supplier/{id}', [SupplierController::class, 'update'])->name('supplier.update');
    Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
    
    // Barang Masuk
    Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('barang-masuk.index');
    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang-masuk.store');
    Route::delete('/barang-masuk/{id}', [BarangMasukController::class, 'destroy'])->name('barang-masuk.destroy');
    
    // Barang Keluar
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])->name('barang-keluar.index');
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store'])->name('barang-keluar.store');
    Route::delete('/barang-keluar/{id}', [BarangKeluarController::class, 'destroy'])->name('barang-keluar.destroy');
    
    // Stock Opname
    Route::get('/stock-opname', [StockOpnameController::class, 'index'])->name('stock-opname.index');
    Route::get('/stock-opname/create', [StockOpnameController::class, 'create'])->name('stock-opname.create');
    Route::post('/stock-opname', [StockOpnameController::class, 'store'])->name('stock-opname.store');
    
    // Stok Barang
    Route::get('/stok-barang', [StokBarangController::class, 'index'])->name('stok-barang.index');
});

// ==================== OWNER ROUTES ====================
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    
    // Kelola Admin (CRUD)
    Route::resource('kelola-admin', KelolaAdminController::class)->except(['show']);
    
    // Monitoring Data
    Route::get('/barang', [MonitoringController::class, 'barang'])->name('barang.index');
    Route::get('/kategori', [MonitoringController::class, 'kategori'])->name('kategori.index');
    Route::get('/supplier', [MonitoringController::class, 'supplier'])->name('supplier.index');
    Route::get('/stok-barang', [MonitoringController::class, 'stokBarang'])->name('stok-barang.index');
    
    // Monitoring Persediaan
    Route::get('/barang-masuk', [MonitoringController::class, 'barangMasuk'])->name('barang-masuk.index');
    Route::get('/barang-keluar', [MonitoringController::class, 'barangKeluar'])->name('barang-keluar.index');
    Route::get('/stock-opname', [MonitoringController::class, 'stockOpname'])->name('stock-opname.index');
    
    // Laporan (PDF)
    Route::get('/laporan/stok-barang', [OwnerLaporanController::class, 'stokBarang'])->name('laporan.stok-barang');
    Route::get('/laporan/barang-masuk', [OwnerLaporanController::class, 'barangMasuk'])->name('laporan.barang-masuk');
    Route::get('/laporan/barang-keluar', [OwnerLaporanController::class, 'barangKeluar'])->name('laporan.barang-keluar');
    Route::get('/laporan/stock-opname', [OwnerLaporanController::class, 'stockOpname'])->name('laporan.stock-opname');
    
    // Riwayat Aktivitas
    Route::get('/riwayat-aktivitas', [RiwayatAktivitasController::class, 'index'])->name('riwayat-aktivitas');
});