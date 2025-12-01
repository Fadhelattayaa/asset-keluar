<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AssetController,
    AssetKeluarController,
    AsalPerolehanController,
    AuthController,
    BarangController,
    DashboardController,
    UserController,
    RoleController,
    PeminjamController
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
    // 💼 ASSET
    // =========================================================
    Route::prefix('asset')->group(function() {
        Route::get('/', [AssetController::class, 'index'])->name('asset.index')->middleware('permission:lihat-asset');
        Route::get('/create', [AssetController::class, 'create'])->name('asset.create')->middleware('permission:tambah-asset');
        Route::post('/', [AssetController::class, 'store'])->name('asset.store')->middleware('permission:tambah-asset');
        Route::get('/export', [AssetController::class, 'export'])->name('asset.export')->middleware('permission:export-asset'); // EXPORT
        Route::get('/{asset}', [AssetController::class, 'show'])->name('asset.show')->middleware('permission:detail-asset');
        Route::get('/{asset}/edit', [AssetController::class, 'edit'])->name('asset.edit')->middleware('permission:edit-asset');
        Route::put('/{asset}', [AssetController::class, 'update'])->name('asset.update')->middleware('permission:edit-asset');
        Route::delete('/{asset}', [AssetController::class, 'destroy'])->name('asset.destroy')->middleware('permission:hapus-asset');
    });

    // =========================================================
    // 🚚 ASSET KELUAR
    // =========================================================
    Route::prefix('asset_keluar')->group(function() {
        Route::get('/', [AssetKeluarController::class, 'index'])->name('asset_keluar.index')->middleware('permission:lihat-asset_keluar');
        Route::get('/create', [AssetKeluarController::class, 'create'])->name('asset_keluar.create')->middleware('permission:tambah-asset_keluar');
        Route::post('/', [AssetKeluarController::class, 'store'])->name('asset_keluar.store')->middleware('permission:tambah-asset_keluar');
        Route::get('/{asset_keluar}', [AssetKeluarController::class, 'show'])->name('asset_keluar.show')->middleware('permission:detail-asset_keluar');
        Route::get('/{asset_keluar}/edit', [AssetKeluarController::class, 'edit'])->name('asset_keluar.edit')->middleware('permission:edit-asset_keluar');
        Route::put('/{asset_keluar}', [AssetKeluarController::class, 'update'])->name('asset_keluar.update')->middleware('permission:edit-asset_keluar');
        Route::delete('/{asset_keluar}', [AssetKeluarController::class, 'destroy'])->name('asset_keluar.destroy')->middleware('permission:hapus-asset_keluar');
    });

    // =========================================================
    // 📦 BARANG
    // =========================================================
    Route::prefix('barang')->group(function() {
        Route::get('/', [BarangController::class, 'index'])->name('barang.index')->middleware('permission:lihat-barang');
        Route::get('/create', [BarangController::class, 'create'])->name('barang.create')->middleware('permission:tambah-barang');
        Route::post('/', [BarangController::class, 'store'])->name('barang.store')->middleware('permission:tambah-barang');
        Route::get('/{barang}', [BarangController::class, 'show'])->name('barang.show')->middleware('permission:detail-barang');
        Route::get('/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit')->middleware('permission:edit-barang');
        Route::put('/{barang}', [BarangController::class, 'update'])->name('barang.update')->middleware('permission:edit-barang');
        Route::delete('/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy')->middleware('permission:hapus-barang');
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

});
