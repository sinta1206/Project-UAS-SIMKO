<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AnggaranKegiatanController;
use App\Http\Controllers\DataAnggotaController;
use App\Http\Controllers\IuranController;
use App\Http\Controllers\ProfilSayaController;
use App\Http\Controllers\TransaksiPemasukanController;
use App\Http\Controllers\TransaksiPengeluaranController;
use App\Http\Controllers\KasBulanController;       // Pastikan ini ada
use App\Http\Controllers\PembayaranKasController;
use App\Http\Controllers\RekeningController;

/*
|--------------------------------------------------------------------------
| 1. ROUTE TAMU (GUEST)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

/*
|--------------------------------------------------------------------------
| 2. ROUTE MEMBER & ADMIN (AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // -------------------------------------------------------
    // A. AREA USER BIASA
    // -------------------------------------------------------
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Profil Anggota
    Route::get('/profil-anggota', [ProfilSayaController::class, 'index'])->name('profilSaya.index');
    Route::get('/profil-anggota/edit', [ProfilSayaController::class, 'edit'])->name('profilSaya.edit');
    Route::put('/profil-anggota/update', [ProfilSayaController::class, 'update'])->name('profilSaya.update');

    // Iuran (User Upload Bukti)
    Route::get('/iuran', [IuranController::class, 'index'])->name('iuran.index');
    Route::get('/iuran/create', [IuranController::class, 'create'])->name('iuran.create');
    Route::post('/iuran/store', [IuranController::class, 'store'])->name('iuran.store');

    // PERBAIKAN: Menggunakan {id} bukan {iuran} agar data form edit muncul
    Route::get('/iuran/{id}/edit', [IuranController::class, 'edit'])->name('iuran.edit');
    Route::put('/iuran/{id}', [IuranController::class, 'update'])->name('iuran.update');
    Route::delete('/iuran/{id}', [IuranController::class, 'destroy'])->name('iuran.destroy');




    // -------------------------------------------------------
    // B. AREA ADMIN (Prefix: /admin)
    // -------------------------------------------------------
    Route::prefix('admin')->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // --- FITUR MANAJEMEN ---

        // Data Anggota
        Route::get('/data-anggota', [DataAnggotaController::class, 'index'])->name('dataAnggota.index');
        Route::post('/anggota/store', [DataAnggotaController::class, 'store'])->name('dataAnggota.store');
        Route::get('/anggota/{dataAnggota}/edit', [DataAnggotaController::class, 'edit'])->name('dataAnggota.edit');
        Route::put('/anggota/{dataAnggota}/update', [DataAnggotaController::class, 'update'])->name('dataAnggota.update');
        Route::delete('/anggota/{dataAnggota}/delete', [DataAnggotaController::class, 'destroy'])->name('dataAnggota.destroy');

        // Pemasukan
        Route::get('/transaksi-pemasukan', [TransaksiPemasukanController::class, 'index'])->name('transaksiPemasukan.index');
        Route::get('/transaksi-pemasukan/create', [TransaksiPemasukanController::class, 'create'])->name('transaksiPemasukan.create');
        Route::post('/transaksi-pemasukan/store', [TransaksiPemasukanController::class, 'store'])->name('transaksiPemasukan.store');
        Route::get('/transaksi-pemasukan/{transaksiPemasukan}/edit', [TransaksiPemasukanController::class, 'edit'])->name('transaksiPemasukan.edit');
        Route::put('/transaksi-pemasukan/{transaksiPemasukan}/update', [TransaksiPemasukanController::class, 'update'])->name('transaksiPemasukan.update');
        Route::delete('/transaksi-pemasukan/{transaksiPemasukan}/delete', [TransaksiPemasukanController::class, 'destroy'])->name('transaksiPemasukan.destroy');

        // Pengeluaran
        Route::get('/transaksi-pengeluaran', [TransaksiPengeluaranController::class, 'index'])->name('transaksiPengeluaran.index');
        Route::get('/transaksi-pengeluaran/create', [TransaksiPengeluaranController::class, 'create'])->name('transaksiPengeluaran.create');
        Route::post('/transaksi-pengeluaran/store', [TransaksiPengeluaranController::class, 'store'])->name('transaksiPengeluaran.store');
        Route::get('/transaksi-pengeluaran/{transaksiPengeluaran}/edit', [TransaksiPengeluaranController::class, 'edit'])->name('transaksiPengeluaran.edit');
        Route::put('/transaksi-pengeluaran/{transaksiPengeluaran}/update', [TransaksiPengeluaranController::class, 'update'])->name('transaksiPengeluaran.update');
        Route::delete('/transaksi-pengeluaran/{transaksiPengeluaran}/delete', [TransaksiPengeluaranController::class, 'destroy'])->name('transaksiPengeluaran.destroy');

        // Anggaran
        Route::get('/anggaran-kegiatan', [AnggaranKegiatanController::class, 'index'])->name('anggaranKegiatan.index');
        Route::get('/anggaran-kegiatan/create', [AnggaranKegiatanController::class, 'create'])->name('anggaranKegiatan.create');
        Route::post('/anggaran-kegiatan/store', [AnggaranKegiatanController::class, 'store'])->name('anggaranKegiatan.store');
        Route::get('/anggaran-kegiatan/{anggaranKegiatan}/edit', [AnggaranKegiatanController::class, 'edit'])->name('anggaranKegiatan.edit');
        Route::put('/anggaran-kegiatan/{anggaranKegiatan}/update', [AnggaranKegiatanController::class, 'update'])->name('anggaranKegiatan.update');
        Route::delete('/anggaran-kegiatan/{anggaranKegiatan}/delete', [AnggaranKegiatanController::class, 'destroy'])->name('anggaranKegiatan.destroy');

        // --- FITUR KAS & IURAN ---

        // 1. Daftar Kas Bulanan
        Route::get('/daftar-kas', [PembayaranKasController::class, 'index'])->name('daftarKas.index');
        Route::put('/pembayaran-kas/{id}/konfirmasi', [PembayaranKasController::class, 'update'])->name('pembayaran.konfirmasi');

        // 2. Buat Bulan Kas Baru (TAMBAHAN PENTING)
        Route::get('/kas-bulan/create', [KasBulanController::class, 'create'])->name('kasBulan.create');
        Route::post('/kas-bulan/store', [KasBulanController::class, 'store'])->name('kasBulan.store');

        // 3. Kelola Bukti Iuran (Admin View All) (TAMBAHAN PENTING)
        Route::get('/kelola-iuran', [IuranController::class, 'adminIndex'])->name('admin.iuran.index');

        // 4. Rekening
        Route::get('/rekening', [RekeningController::class, 'index'])->name('rekening.index');
        Route::put('/rekening/{id}/update', [RekeningController::class, 'update'])->name('rekening.update');
        Route::get('/rekening/create', [RekeningController::class, 'create'])->name('rekening.create');
        Route::post('/rekening/store', [RekeningController::class, 'store'])->name('rekening.store');
        Route::get('/rekening/{id}/edit', [RekeningController::class, 'edit'])->name('rekening.edit');
        Route::delete('/rekening/{id}/delete', [RekeningController::class, 'destroy'])->name('rekening.destroy');

    });

});
