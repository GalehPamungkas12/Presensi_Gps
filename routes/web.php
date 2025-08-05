<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\IzinController; // ✅ Tambahkan ini

/*
|--------------------------------------------------------------------------
| ROUTE UNTUK KARYAWAN (Guard: karyawan)
|--------------------------------------------------------------------------
*/
Route::middleware('guest:karyawan')->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/proseslogin', [AuthController::class, 'proseslogin'])->name('proseslogin');
});

Route::middleware('auth:karyawan')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'proseslogout'])->name('logout');

    Route::prefix('presensi')->group(function () {
        Route::get('/', [PresensiController::class, 'index'])->name('presensi.index');
        Route::get('/create', [PresensiController::class, 'create'])->name('presensi.create');
        Route::post('/store', [PresensiController::class, 'store'])->name('presensi.store');

        Route::get('/editprofile', [PresensiController::class, 'editprofile'])->name('presensi.editprofile');
        Route::post('/{nik}/updateprofile', [PresensiController::class, 'updateprofile'])->name('presensi.updateprofile');

        Route::get('/history', [PresensiController::class, 'history'])->name('presensi.history');
        Route::post('/gethistory', [PresensiController::class, 'gethistory'])->name('presensi.gethistory');

        // ROUTE IZIN / SAKIT
        Route::get('/izin', [PresensiController::class, 'izin'])->name('presensi.izin');
        Route::get('/buatizin', [PresensiController::class, 'buatizin'])->name('presensi.buatizin');
        Route::post('/storeizin', [PresensiController::class, 'storeizin'])->name('presensi.storeizin');
    });
});

/*
|--------------------------------------------------------------------------
| ROUTE UNTUK ADMIN (Guard: user)
|--------------------------------------------------------------------------
*/
Route::middleware('guest:user')->group(function () {
    Route::get('/panel/login', function () {
        return view('auth.loginadmin');
    })->name('loginadmin');

    Route::post('/panel/prosesloginadmin', [AuthController::class, 'prosesloginadmin'])->name('prosesloginadmin');
});

Route::middleware('auth:user')->prefix('panel')->group(function () {
    Route::get('/dashboardadmin', [DashboardController::class, 'dashboardadmin'])->name('admin.dashboard');
    Route::get('/logoutadmin', [AuthController::class, 'proseslogoutadmin'])->name('admin.logout');

    // Manajemen Karyawan
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('admin.karyawan.index');
    Route::post('/karyawan/store', [KaryawanController::class, 'store'])->name('admin.karyawan.store');
    Route::get('/karyawan/{nik}/edit', [KaryawanController::class, 'edit'])->name('admin.karyawan.edit');
    Route::put('/karyawan/{nik}/update', [KaryawanController::class, 'update'])->name('admin.karyawan.update');
    Route::delete('/karyawan/{nik}/destroy', [KaryawanController::class, 'destroy'])->name('admin.karyawan.destroy');

    // Departemen
    Route::get('/departemen', [DepartemenController::class, 'index'])->name('admin.departemen.index');
    Route::post('/departemen/store', [DepartemenController::class, 'store'])->name('admin.departemen.store');
    Route::get('/departemen/{kode_dept}/edit', [DepartemenController::class, 'edit'])->name('admin.departemen.edit');
    Route::put('/departemen/{kode_dept}', [DepartemenController::class, 'update'])->name('admin.departemen.update');
    Route::delete('/departemen/{kode_dept}', [DepartemenController::class, 'destroy'])->name('admin.departemen.destroy');

    // Monitoring Presensi
    Route::get('/presensi/monitoring', [PresensiController::class, 'monitoring'])->name('presensi.monitoring');

    // ✅ Izin / Sakit Monitoring
    Route::get('/izin', [IzinController::class, 'index'])->name('admin.izin.index');
    Route::post('/izin/{id}/approve', [IzinController::class, 'approve'])->name('admin.izin.approve');
    Route::post('/izin/{id}/reject', [IzinController::class, 'reject'])->name('admin.izin.reject');
});
