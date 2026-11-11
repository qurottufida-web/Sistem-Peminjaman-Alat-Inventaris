<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// ----- Auth (bawaan Breeze) -----
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {

    // ----- Dashboard utama setelah login -----
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('dashboard.admin'),
            'petugas' => redirect()->route('dashboard.petugas'),
            'peminjam' => redirect()->route('dashboard.peminjam'),
            default => abort(403),
        };
    })->name('dashboard');

    // ----- Notifikasi (semua role) -----
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::delete('/notifikasi/{notifikasi}', [NotifikasiController::class, 'destroy'])->name('notifikasi.destroy');


    // ----- Dashboard per role -----
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::get('/dashboard/petugas', [DashboardController::class, 'petugas'])
        ->middleware('role:petugas,admin')
        ->name('dashboard.petugas');

    Route::get('/dashboard/peminjam', [DashboardController::class, 'peminjam'])
        ->middleware('role:peminjam')
        ->name('dashboard.peminjam');

    // ----- Profil -----
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ----- Kelola Pengguna: KHUSUS Admin (tambah akun Petugas TU, dll) -----
    // Sengaja tidak ada route destroy, sesuai keputusan: nonaktifkan lewat
    // toggle "is_active", bukan hapus permanen.
    Route::middleware('role:admin')->group(function () {
        Route::resource('pengguna', PenggunaController::class)
            ->except(['show', 'destroy']);
    });

    // ----- Master Data Barang & Kategori -----
    Route::middleware('role:admin,petugas')->group(function () {

        // Barang
        Route::resource('barang', BarangController::class)
            ->except(['show']);

        // Kategori
        Route::get('/kategori', [KategoriBarangController::class, 'index'])
            ->name('kategori.index');

        Route::post('/kategori', [KategoriBarangController::class, 'store'])
            ->name('kategori.store');

        Route::put('/kategori/{kategori}', [KategoriBarangController::class, 'update'])
            ->name('kategori.update');

        Route::delete('/kategori/{kategori}', [KategoriBarangController::class, 'destroy'])
            ->name('kategori.destroy');

        // Laporan kerusakan
        Route::get('/laporan-kerusakan', [LaporanKerusakanController::class, 'index'])
            ->name('laporan-kerusakan.index');

        // Laporan & Rekap (rekap kondisi barang + rekap transaksi per periode, bisa dicetak)
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::post('/laporan-kerusakan/{laporan}/tindak-lanjut', [LaporanKerusakanController::class, 'tindakLanjuti'])
            ->name('laporan-kerusakan.tindak-lanjut');

        // Persetujuan peminjaman
        Route::post('/peminjaman/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])
            ->name('peminjaman.setujui');

        Route::post('/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])
            ->name('peminjaman.tolak');

        Route::post('/peminjaman/{peminjaman}/siap-diambil', [PeminjamanController::class, 'siapDiambil'])
            ->name('peminjaman.siap-diambil');

        Route::post('/peminjaman/{peminjaman}/selesaikan', [PeminjamanController::class, 'selesaikan'])
            ->name('peminjaman.selesaikan');

        Route::post('/peminjaman/{peminjaman}/catatan', [PeminjamanController::class, 'simpanCatatan'])
            ->name('peminjaman.catatan');
    });

    // ----- Transaksi Peminjaman -----
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])
        ->name('peminjaman.show');

    // ----- Khusus Peminjam -----
    Route::middleware('role:peminjam')->group(function () {

        Route::get('/peminjaman-baru', [PeminjamanController::class, 'create'])
            ->name('peminjaman.create');

        Route::post('/peminjaman-baru', [PeminjamanController::class, 'store'])
            ->name('peminjaman.store');

        Route::post('/peminjaman/{peminjaman}/konfirmasi-pengambilan', [PeminjamanController::class, 'konfirmasiPengambilan'])
            ->name('peminjaman.konfirmasi-pengambilan');

        Route::post('/peminjaman/{peminjaman}/konfirmasi-pengembalian', [PeminjamanController::class, 'konfirmasiPengembalian'])
            ->name('peminjaman.konfirmasi-pengembalian');

        Route::post('/peminjaman/{peminjaman}/lapor-kerusakan', [LaporanKerusakanController::class, 'store'])
            ->name('laporan-kerusakan.store');
    });
});
