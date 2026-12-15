<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\DataBarangController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PenggunaanTintaController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\StokOpnameController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\AuthController;

// ==============================
// Route publik (belum login)
// ==============================
Route::get('/', function () {
    return view('login.login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==============================
// Route yang butuh login (auth.custom)
// ==============================
Route::middleware('auth.custom')->group(function () {

    Route::get('/Dashboard', [DashboardController::class, 'index'])->name('Dashboard');

    // Data Barang
    Route::get('/data-barang', [DataBarangController::class, 'index'])->name('Data-Barang');
    Route::post('/data-barang', [DataBarangController::class, 'store'])->name('data-barang.store');
    Route::get('/data-barang/{barang}', [DataBarangController::class, 'show'])->name('data-barang.show');
    Route::put('/data-barang/{barang}', [DataBarangController::class, 'update'])->name('data-barang.update');
    Route::delete('/data-barang/bulk-delete', [DataBarangController::class, 'bulkDestroy'])->name('data-barang.bulk-destroy');
    Route::delete('/data-barang/{barang}', [DataBarangController::class, 'destroy'])->name('data-barang.destroy');
    Route::post('/data-barang/kategori', [DataBarangController::class, 'storeKategori'])->name('data-kategori.store');
    Route::put('/data-kategori/{id}', [DataBarangController::class, 'updateKategori'])->name('data-kategori.update');
    Route::delete('/data-kategori/{id}', [DataBarangController::class, 'destroyKategori'])->name('data-kategori.destroy');

    // Barang Masuk
    Route::get('/BarangMasuk', [BarangMasukController::class, 'index'])->name('Barang-Masuk');
    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang-masuk.store');
    Route::get('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'show'])->name('barang-masuk.show');
    Route::put('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'update'])->name('barang-masuk.update');
    Route::delete('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'destroy'])->name('barang-masuk.destroy');

    // Divisi
    Route::get('/Divisi', [DivisiController::class, 'index'])->name('Divisi');
    Route::post('/Divisi', [DivisiController::class, 'store'])->name('divisi.store');
    Route::put('/Divisi/{divisi}', [DivisiController::class, 'update'])->name('divisi.update');
    Route::delete('/Divisi/{divisi}', [DivisiController::class, 'destroy'])->name('divisi.destroy');
    Route::get('/divisi/{divisi}/detail', [DivisiController::class, 'detail'])->name('divisi.detail');

    // Penggunaan Tinta
    Route::get('/penggunaan-tinta', [PenggunaanTintaController::class, 'index'])->name('penggunaan-tinta.index');
    Route::post('/penggunaan-tinta', [PenggunaanTintaController::class, 'store'])->name('penggunaan-tinta.store');
    Route::put('/penggunaan-tinta/{penggunaanTinta}', [PenggunaanTintaController::class, 'update'])->name('penggunaan-tinta.update');
    Route::delete('/penggunaan-tinta/{penggunaanTinta}', [PenggunaanTintaController::class, 'destroy'])->name('penggunaan-tinta.destroy');

    // Printer (nested di dalam Divisi)
    Route::prefix('divisi/{divisi}/printer')
        ->name('divisi.printer.')
        ->controller(DivisiController::class)
        ->group(function () {
            Route::get('/', 'printerIndex')->name('index');
            Route::post('/', 'printerStore')->name('store');
            Route::put('/{printer}', 'printerUpdate')->name('update');
            Route::delete('/{printer}', 'printerDestroy')->name('destroy');
        });

    // Sub Divisi (nested di dalam Divisi)
    Route::prefix('divisi/{divisi}/sub-divisi')
        ->name('divisi.sub-divisi.')
        ->controller(DivisiController::class)
        ->group(function () {
            Route::get('/', 'subDivisiIndex')->name('index');
            Route::post('/', 'subDivisiStore')->name('store');
            Route::put('/{subDivisi}', 'subDivisiUpdate')->name('update');
            Route::delete('/{subDivisi}', 'subDivisiDestroy')->name('destroy');
        });

    // Laporan
    Route::get('/Laporan', [LaporanController::class, 'index'])->name('Laporan');
    Route::get('/Laporan/export', [LaporanController::class, 'export'])->name('Laporan.export');

    // Notifikasi
    Route::get('/Notifikasi', [NotifikasiController::class, 'index'])->name('Notifikasi');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::delete('/notifikasi/{notifikasi}', [NotifikasiController::class, 'destroy'])->name('notifikasi.destroy');

    // Pengaturan
    Route::get('/Pengaturan', [PengaturanController::class, 'index'])->name('Pengaturan');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
    Route::post('/pengaturan/rollover-stok', [PengaturanController::class, 'rolloverStok'])->name('pengaturan.rollover-stok');

    // Penggunaan Tinta
    Route::get('/PenggunaanTinta', [PenggunaanTintaController::class, 'index'])->name('Penggunaan-Tinta');

    // Stock Opname
    Route::get('/StokOpname', [StokOpnameController::class, 'index'])->name('Stock-Opname');
    Route::post('/stok-opname', [StokOpnameController::class, 'store'])->name('stok-opname.store');
    Route::put('/stok-opname/detail/{stockOpnameDetail}', [StokOpnameController::class, 'updateDetail'])->name('stok-opname.detail.update');
    Route::put('/stok-opname/{stockOpnameSesi}/simpan-massal', [StokOpnameController::class, 'updateDetailBulk'])->name('stok-opname.detail.updateBulk');
    Route::put('/stok-opname/{stockOpnameSesi}/selesai', [StokOpnameController::class, 'selesai'])->name('stok-opname.selesai');
    Route::delete('/stok-opname/{stockOpnameSesi}/batal', [StokOpnameController::class, 'batal'])->name('stok-opname.batal');

    // ==============================
    // Route Pengguna — khusus super_admin
    // ==============================
    Route::middleware('superadmin')->group(function () {
        Route::get('/Pengguna', [PenggunaController::class, 'index'])->name('Pengguna');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    });

});
