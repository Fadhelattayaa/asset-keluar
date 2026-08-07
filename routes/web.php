<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AsetKendaraanController,
    AsetElektronikController,
    AsalPerolehanController,
    AsetPerabotKantorController,
    AuthController,
    DashboardController,
    UserController,
    RoleController,
    LaporanAsetKendaraanController,
    LaporanAsetElektronikController,
    LaporanAsetPerabotKantorController,
    LaporanMutasiAsetController,
    LaporanPemeliharaanAsetController,
    PeminjamController,
    LaporanPeminjamanAsetController,
    LaporanPeminjamController,
    LaporanPenempatanAsetController,
    LaporanPenghapusanAsetController,
    MutasiAsetController,
    PemeliharaanAsetController,
    PeminjamanAsetController,
    PenempatanAsetController,
    PenghapusanAsetController
};

// Redirect ke login
Route::get('/', fn() => redirect('/login'));

// ============================
// 🔐 LOGIN & LOGOUT
// ============================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================
// 🧭 HALAMAN YANG BUTUH LOGIN
// ============================
Route::middleware('auth')->group(function() {
    
    // 🏠 Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================================================
    // 🚗 ASET KENDARAAN
    // =========================================================
    Route::prefix('aset_kendaraan')->group(function () {
        Route::get('/', [AsetKendaraanController::class, 'index'])->name('aset_kendaraan.index')->middleware('permission:lihat-aset_kendaraan');
        Route::get('/create', [AsetKendaraanController::class, 'create'])->name('aset_kendaraan.create')->middleware('permission:tambah-aset_kendaraan');
        Route::post('/', [AsetKendaraanController::class, 'store'])->name('aset_kendaraan.store')->middleware('permission:tambah-aset_kendaraan');
        Route::get('/{aset_kendaraan}', [AsetKendaraanController::class, 'show'])->name('aset_kendaraan.show')->middleware('permission:detail-aset_kendaraan');
        Route::get('/{aset_kendaraan}/edit', [AsetKendaraanController::class, 'edit'])->name('aset_kendaraan.edit')->middleware('permission:edit-aset_kendaraan');
        Route::put('/{aset_kendaraan}', [AsetKendaraanController::class, 'update'])->name('aset_kendaraan.update')->middleware('permission:edit-aset_kendaraan');
        Route::delete('/{aset_kendaraan}', [AsetKendaraanController::class, 'destroy'])->name('aset_kendaraan.destroy')->middleware('permission:hapus-aset_kendaraan');
    });

    // =========================================================
    // 💻 ASET ELEKTRONIK
    // =========================================================
    Route::prefix('aset_elektronik')->group(function () {
        Route::get('/', [AsetElektronikController::class, 'index'])->name('aset_elektronik.index')->middleware('permission:lihat-aset_elektronik');
        Route::get('/create', [AsetElektronikController::class, 'create'])->name('aset_elektronik.create')->middleware('permission:tambah-aset_elektronik');
        Route::post('/', [AsetElektronikController::class, 'store'])->name('aset_elektronik.store')->middleware('permission:tambah-aset_elektronik');
        Route::get('/{aset_elektronik}', [AsetElektronikController::class, 'show'])->name('aset_elektronik.show')->middleware('permission:detail-aset_elektronik');
        Route::get('/{aset_elektronik}/edit', [AsetElektronikController::class, 'edit'])->name('aset_elektronik.edit')->middleware('permission:edit-aset_elektronik');
        Route::put('/{aset_elektronik}', [AsetElektronikController::class, 'update'])->name('aset_elektronik.update')->middleware('permission:edit-aset_elektronik');
        Route::delete('/{aset_elektronik}', [AsetElektronikController::class, 'destroy'])->name('aset_elektronik.destroy')->middleware('permission:hapus-aset_elektronik');
    });

    // =========================================================
    // 🪑 ASET PERABOT KANTOR
    // =========================================================
    Route::prefix('aset_perabot_kantor')->group(function () {
        Route::get('/', [AsetPerabotKantorController::class, 'index'])->name('aset_perabot_kantor.index')->middleware('permission:lihat-aset_perabot_kantor');
        Route::get('/create', [AsetPerabotKantorController::class, 'create'])->name('aset_perabot_kantor.create')->middleware('permission:tambah-aset_perabot_kantor');
        Route::post('/', [AsetPerabotKantorController::class, 'store'])->name('aset_perabot_kantor.store')->middleware('permission:tambah-aset_perabot_kantor');
        Route::get('/{aset_perabot_kantor}', [AsetPerabotKantorController::class, 'show'])->name('aset_perabot_kantor.show')->middleware('permission:detail-aset_perabot_kantor');
        Route::get('/{aset_perabot_kantor}/edit', [AsetPerabotKantorController::class, 'edit'])->name('aset_perabot_kantor.edit')->middleware('permission:edit-aset_perabot_kantor');
        Route::put('/{aset_perabot_kantor}', [AsetPerabotKantorController::class, 'update'])->name('aset_perabot_kantor.update')->middleware('permission:edit-aset_perabot_kantor');
        Route::delete('/{aset_perabot_kantor}', [AsetPerabotKantorController::class, 'destroy'])->name('aset_perabot_kantor.destroy')->middleware('permission:hapus-aset_perabot_kantor');
    });

    // =========================================================
    // 🤝 PEMINJAMANAN ASET
    // =========================================================
    Route::prefix('peminjaman_aset')->group(function () {
        Route::get('/', [PeminjamanAsetController::class, 'index'])->name('peminjaman_aset.index')->middleware('permission:lihat-peminjaman_aset');
        Route::get('/create', [PeminjamanAsetController::class, 'create'])->name('peminjaman_aset.create')->middleware('permission:tambah-peminjaman_aset');
        Route::post('/', [PeminjamanAsetController::class, 'store'])->name('peminjaman_aset.store')->middleware('permission:tambah-peminjaman_aset');
        Route::get('/{peminjaman_aset}', [PeminjamanAsetController::class, 'show'])->name('peminjaman_aset.show')->middleware('permission:detail-peminjaman_aset');
        Route::get('/{peminjaman_aset}/edit', [PeminjamanAsetController::class, 'edit'])->name('peminjaman_aset.edit')->middleware('permission:edit-peminjaman_aset');
        Route::put('/{peminjaman_aset}', [PeminjamanAsetController::class, 'update'])->name('peminjaman_aset.update')->middleware('permission:edit-peminjaman_aset');
        Route::delete('/{peminjaman_aset}', [PeminjamanAsetController::class, 'destroy'])->name('peminjaman_aset.destroy')->middleware('permission:hapus-peminjaman_aset');
        Route::put('/{peminjaman_aset}/approve',
        [PeminjamanAsetController::class, 'approve'])
        ->name('peminjaman_aset.approve')
        ->middleware('permission:approve-peminjaman_aset');

    Route::put('/{peminjaman_aset}/reject',
        [PeminjamanAsetController::class, 'reject'])
        ->name('peminjaman_aset.reject')
        ->middleware('permission:reject-peminjaman_aset');

    Route::put('/{peminjaman_aset}/selesai',
        [PeminjamanAsetController::class, 'selesai'])
        ->name('peminjaman_aset.selesai')
        ->middleware('permission:selesai-peminjaman_aset');
    });

    // =========================================================
    // 📍 PENEMPATAN ASET
    // =========================================================
    Route::prefix('penempatan_aset')->group(function () {
        Route::get('/', [PenempatanAsetController::class, 'index'])->name('penempatan_aset.index')->middleware('permission:lihat-penempatan_aset');
        Route::get('/create', [PenempatanAsetController::class, 'create'])->name('penempatan_aset.create')->middleware('permission:tambah-penempatan_aset');
        Route::post('/', [PenempatanAsetController::class, 'store'])->name('penempatan_aset.store')->middleware('permission:tambah-penempatan_aset');
        Route::get('/{penempatan_aset}', [PenempatanAsetController::class, 'show'])->name('penempatan_aset.show')->middleware('permission:detail-penempatan_aset');
        Route::get('/{penempatan_aset}/edit', [PenempatanAsetController::class, 'edit'])->name('penempatan_aset.edit')->middleware('permission:edit-penempatan_aset');
        Route::put('/{penempatan_aset}', [PenempatanAsetController::class, 'update'])->name('penempatan_aset.update')->middleware('permission:edit-penempatan_aset');
        Route::delete('/{penempatan_aset}', [PenempatanAsetController::class, 'destroy'])->name('penempatan_aset.destroy')->middleware('permission:hapus-penempatan_aset');
    });

    // =========================================================
    // 🔄 MUTASI ASET
    // =========================================================
    Route::prefix('mutasi_aset')->group(function () {
        Route::get('/', [MutasiAsetController::class, 'index'])->name('mutasi_aset.index')->middleware('permission:lihat-mutasi_aset');
        Route::get('/create', [MutasiAsetController::class, 'create'])->name('mutasi_aset.create')->middleware('permission:tambah-mutasi_aset');
        Route::post('/', [MutasiAsetController::class, 'store'])->name('mutasi_aset.store')->middleware('permission:tambah-mutasi_aset');
        Route::get('/{mutasi_aset}', [MutasiAsetController::class, 'show'])->name('mutasi_aset.show')->middleware('permission:detail-mutasi_aset');
        Route::get('/{mutasi_aset}/edit', [MutasiAsetController::class, 'edit'])->name('mutasi_aset.edit')->middleware('permission:edit-mutasi_aset');
        Route::put('/{mutasi_aset}', [MutasiAsetController::class, 'update'])->name('mutasi_aset.update')->middleware('permission:edit-mutasi_aset');
        Route::delete('/{mutasi_aset}', [MutasiAsetController::class, 'destroy'])->name('mutasi_aset.destroy')->middleware('permission:hapus-mutasi_aset');
    });

    // =========================================================
    // 🔧 PEMELIHARAAN ASET
    // =========================================================
    Route::prefix('pemeliharaan_aset')->group(function () {
        Route::get('/', [PemeliharaanAsetController::class, 'index'])->name('pemeliharaan_aset.index')->middleware('permission:lihat-pemeliharaan_aset');
        Route::get('/create', [PemeliharaanAsetController::class, 'create'])->name('pemeliharaan_aset.create')->middleware('permission:tambah-pemeliharaan_aset');
        Route::post('/', [PemeliharaanAsetController::class, 'store'])->name('pemeliharaan_aset.store')->middleware('permission:tambah-pemeliharaan_aset');
        Route::get('/{pemeliharaan_aset}', [PemeliharaanAsetController::class, 'show'])->name('pemeliharaan_aset.show')->middleware('permission:detail-pemeliharaan_aset');
        Route::get('/{pemeliharaan_aset}/edit', [PemeliharaanAsetController::class, 'edit'])->name('pemeliharaan_aset.edit')->middleware('permission:edit-pemeliharaan_aset');
        Route::put('/{pemeliharaan_aset}', [PemeliharaanAsetController::class, 'update'])->name('pemeliharaan_aset.update')->middleware('permission:edit-pemeliharaan_aset');
        Route::delete('/{pemeliharaan_aset}', [PemeliharaanAsetController::class, 'destroy'])->name('pemeliharaan_aset.destroy')->middleware('permission:hapus-pemeliharaan_aset');
    });

    // =========================================================
    // 🗑️ PENGHAPUSAN ASET
    // =========================================================
    Route::prefix('penghapusan_aset')->group(function () {
        Route::get('/', [PenghapusanAsetController::class, 'index'])->name('penghapusan_aset.index')->middleware('permission:lihat-penghapusan_aset');
        Route::get('/create', [PenghapusanAsetController::class, 'create'])->name('penghapusan_aset.create')->middleware('permission:tambah-penghapusan_aset');
        Route::post('/', [PenghapusanAsetController::class, 'store'])->name('penghapusan_aset.store')->middleware('permission:tambah-penghapusan_aset');
        Route::get('/{penghapusan_aset}', [PenghapusanAsetController::class, 'show'])->name('penghapusan_aset.show')->middleware('permission:detail-penghapusan_aset');
        Route::get('/{penghapusan_aset}/edit', [PenghapusanAsetController::class, 'edit'])->name('penghapusan_aset.edit')->middleware('permission:edit-penghapusan_aset');
        Route::put('/{penghapusan_aset}', [PenghapusanAsetController::class, 'update'])->name('penghapusan_aset.update')->middleware('permission:edit-penghapusan_aset');
        Route::delete('/{penghapusan_aset}', [PenghapusanAsetController::class, 'destroy'])->name('penghapusan_aset.destroy')->middleware('permission:hapus-penghapusan_aset');
    });

    // =========================================================
    // 🏷️ ASAL PEROLEHAN
    // =========================================================
    Route::prefix('asal_perolehan')->group(function() {
        Route::get('/', [AsalPerolehanController::class, 'index'])->name('asal_perolehan.index')->middleware('permission:lihat-asal_perolehan');
        Route::get('/create', [AsalPerolehanController::class, 'create'])->name('asal_perolehan.create')->middleware('permission:tambah-asal_perolehan');
        Route::post('/', [AsalPerolehanController::class, 'store'])->name('asal_perolehan.store')->middleware('permission:tambah-asal_perolehan');
        Route::get('/{asal_perolehan}', [AsalPerolehanController::class, 'show'])->name('asal_perolehan.show')->middleware('permission:detail-asal_perolehan');
        Route::get('/{asal_perolehan}/edit', [AsalPerolehanController::class, 'edit'])->name('asal_perolehan.edit')->middleware('permission:edit-asal_perolehan');
        Route::put('/{asal_perolehan}', [AsalPerolehanController::class, 'update'])->name('asal_perolehan.update')->middleware('permission:edit-asal_perolehan');
        Route::delete('/{asal_perolehan}', [AsalPerolehanController::class, 'destroy'])->name('asal_perolehan.destroy')->middleware('permission:hapus-asal_perolehan');
    });

    // =========================================================
    // 🙋‍♂️ PEMINJAM
    // =========================================================
    Route::prefix('peminjam')->group(function() {
        Route::get('/', [PeminjamController::class, 'index'])->name('peminjam.index')->middleware('permission:lihat-peminjam');
        Route::get('/create', [PeminjamController::class, 'create'])->name('peminjam.create')->middleware('permission:tambah-peminjam');
        Route::post('/', [PeminjamController::class, 'store'])->name('peminjam.store')->middleware('permission:tambah-peminjam');
        Route::get('/{peminjam}', [PeminjamController::class, 'show'])->name('peminjam.show')->middleware('permission:detail-peminjam');
        Route::get('/{peminjam}/edit', [PeminjamController::class, 'edit'])->name('peminjam.edit')->middleware('permission:edit-peminjam');
        Route::put('/{peminjam}', [PeminjamController::class, 'update'])->name('peminjam.update')->middleware('permission:edit-peminjam');
        Route::delete('/{peminjam}', [PeminjamController::class, 'destroy'])->name('peminjam.destroy')->middleware('permission:hapus-peminjam');
    });

    // =========================================================
    // 👤 USER
    // =========================================================
    Route::prefix('user')->group(function() {
        Route::get('/', [UserController::class, 'index'])->name('user.index')->middleware('permission:lihat-user');
        Route::get('/create', [UserController::class, 'create'])->name('user.create')->middleware('permission:tambah-user');
        Route::post('/', [UserController::class, 'store'])->name('user.store')->middleware('permission:tambah-user');
        Route::get('/{user}', [UserController::class, 'show'])->name('user.show')->middleware('permission:detail-user');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('user.edit')->middleware('permission:edit-user');
        Route::put('/{user}', [UserController::class, 'update'])->name('user.update')->middleware('permission:edit-user');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('user.destroy')->middleware('permission:hapus-user');
    });

    // =========================================================
    // 🔑 ROLE
    // =========================================================
    Route::prefix('roles')->group(function() {
        Route::get('/', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:lihat-role');
        Route::get('/create', [RoleController::class, 'create'])->name('roles.create')->middleware('permission:tambah-role');
        Route::post('/', [RoleController::class, 'store'])->name('roles.store')->middleware('permission:tambah-role');
        Route::get('/{role}', [RoleController::class, 'show'])->name('roles.show')->middleware('permission:detail-role');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('permission:edit-role');
        Route::put('/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('permission:edit-role');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('permission:hapus-role');
    });
    

    // =========================================================
    // 👤 LAPORAN PEMINJAM
    // =========================================================
    Route::prefix('laporan-peminjam')->group(function () {
        Route::get('/', [LaporanPeminjamController::class, 'index'])->name('laporan-peminjam.index')->middleware('permission:lihat-laporan-peminjam');
        Route::get('/cetak', [LaporanPeminjamController::class, 'cetak'])->name('laporan-peminjam.cetak')->middleware('permission:cetak-laporan-peminjam');
    });

    // =========================================================
    // 🚗 LAPORAN ASET KENDARAAN
    // =========================================================
    Route::prefix('laporan-aset_kendaraan')->group(function () {
        Route::get('/', [LaporanAsetKendaraanController::class, 'index'])->name('laporan-aset_kendaraan.index') ->middleware('permission:lihat-laporan-aset_kendaraan');
        Route::get('/cetak', [LaporanAsetKendaraanController::class, 'cetak'])->name('laporan-aset_kendaraan.cetak') ->middleware('permission:cetak-laporan-aset_kendaraan');
    });

    // =========================================================
    // 💻 LAPORAN ASET ELEKTRONIK
    // =========================================================
    Route::prefix('laporan-aset_elektronik')->group(function () {
        Route::get('/', [LaporanAsetElektronikController::class, 'index'])->name('laporan-aset_elektronik.index')->middleware('permission:lihat-laporan-aset_elektronik');
        Route::get('/cetak', [LaporanAsetElektronikController::class, 'cetak'])->name('laporan-aset_elektronik.cetak')->middleware('permission:cetak-laporan-aset_elektronik');
    });

    // =========================================================
    // 🪑 LAPORAN ASET PERABOT KANTOR
    // =========================================================
    Route::prefix('laporan-aset_perabot_kantor')->group(function () {
        Route::get('/', [LaporanAsetPerabotKantorController::class, 'index'])->name('laporan-aset_perabot_kantor.index')->middleware('permission:lihat-laporan-aset_perabot_kantor');
        Route::get('/cetak', [LaporanAsetPerabotKantorController::class, 'cetak'])->name('laporan-aset_perabot_kantor.cetak')->middleware('permission:cetak-laporan-aset_perabot_kantor');
    });

    // =========================================================
    // 🤝 LAPORAN PEMINJAMAN ASET
    // =========================================================
    Route::prefix('laporan-peminjaman_aset')->group(function () {
        Route::get('/', [LaporanPeminjamanAsetController::class, 'index'])->name('laporan-peminjaman_aset.index')->middleware('permission:lihat-laporan-peminjaman_aset');
        Route::get('/cetak', [LaporanPeminjamanAsetController::class, 'cetak'])->name('laporan-peminjaman_aset.cetak')->middleware('permission:cetak-laporan-peminjaman_aset');
    });
    
    // =========================================================
    // 📍 LAPORAN ASET PENEMPATAN
    // =========================================================
    Route::prefix('laporan-penempatan_aset')->group(function () {
        Route::get('/', [LaporanPenempatanAsetController::class, 'index'])->name('laporan-penempatan_aset.index')->middleware('permission:lihat-laporan-penempatan_aset');
        Route::get('/cetak', [LaporanPenempatanAsetController::class, 'cetak'])->name('laporan-penempatan_aset.cetak')->middleware('permission:cetak-laporan-penempatan_aset');
    });

    // =========================================================
    // 🔄 LAPORAN MUTASI ASET
    // =========================================================
    Route::prefix('laporan-mutasi_aset')->group(function () {
        Route::get('/', [LaporanMutasiAsetController::class, 'index'])->name('laporan-mutasi_aset.index')->middleware('permission:lihat-laporan-mutasi_aset');
        Route::get('/cetak', [LaporanMutasiAsetController::class, 'cetak'])->name('laporan-mutasi_aset.cetak')->middleware('permission:cetak-laporan-mutasi_aset');
    });

    // =========================================================
    // 🔧 LAPORAN PEMELIHARAAN ASET
    // =========================================================
    Route::prefix('laporan-pemeliharaan_aset')->group(function () {
        Route::get('/', [LaporanPemeliharaanAsetController::class, 'index'])->name('laporan-pemeliharaan_aset.index')->middleware('permission:lihat-laporan-pemeliharaan_aset');
        Route::get('/cetak', [LaporanPemeliharaanAsetController::class, 'cetak'])->name('laporan-pemeliharaan_aset.cetak')->middleware('permission:cetak-laporan-pemeliharaan_aset');
    });

    // =========================================================
    // 🗑️ LAPORAN PENGHAPUSAN ASET
    // =========================================================
    Route::prefix('laporan-penghapusan_aset')->group(function () {
        Route::get('/', [LaporanPenghapusanAsetController::class, 'index'])->name('laporan-penghapusan_aset.index')->middleware('permission:lihat-laporan-penghapusan_aset');
        Route::get('/cetak', [LaporanPenghapusanAsetController::class, 'cetak'])->name('laporan-penghapusan_aset.cetak')->middleware('permission:cetak-laporan-penghapusan_aset');
    });
});
