<?php

use App\Http\Controllers\Admin\DataUserController;
use App\Http\Controllers\Admin\LayananTambahanController;
use App\Http\Controllers\Admin\PropertiAvailabilityController;
use App\Http\Controllers\Admin\PropertiController;
use App\Http\Controllers\Admin\ReservasiMonitorController;
use App\Http\Controllers\Admin\ReservasiPembayaranController;
use App\Http\Controllers\Admin\ReservasiStaffController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\Tamu\KatalogController;
use App\Http\Controllers\Tamu\ReservasiTamuController;
use App\Http\Controllers\Tamu\RiwayatTamuController;
use App\Http\Controllers\WelcomeController;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// })->middleware('guest');

Route::get('/', [WelcomeController::class, 'index'])->name('welcome')->middleware('guest');
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::middleware(['role:supervisor'])->group(function () {
        Route::resource('propertis', PropertiController::class);
        Route::resource('layanan-tambahans', LayananTambahanController::class);
    });
});

Route::middleware(['auth', 'role:supervisor|stafresepsionis'])->group(function () {

    Route::get('reservasis', [ReservasiMonitorController::class, 'index'])->name('reservasis.index');
    Route::get('reservasis/{reservasi}', [ReservasiMonitorController::class, 'show'])->name('reservasis.show');
    Route::patch('reservasis/{reservasi}/confirm', [ReservasiMonitorController::class, 'confirm'])->name('reservasis.confirm');
    Route::patch('reservasis/{reservasi}/checkin', [ReservasiMonitorController::class, 'checkin'])->name('reservasis.checkin');
    Route::patch('reservasis/{reservasi}/selesai', [ReservasiMonitorController::class, 'selesai'])->name('reservasis.selesai');
    Route::patch('reservasis/{reservasi}/cancel', [ReservasiMonitorController::class, 'cancel'])->name('reservasis.cancel');

    Route::get('/availability/propertis', [PropertiAvailabilityController::class, 'index'])->name('availability.propertis.index');
    Route::patch('/availability/propertis/{properti}/units', [PropertiAvailabilityController::class, 'updateUnits'])->name('availability.propertis.units');
    Route::patch('/availability/propertis/{properti}/toggle', [PropertiAvailabilityController::class, 'toggle'])->name('availability.propertis.toggle');

    Route::patch('reservasis/{reservasi}/pembayaran/upload', [ReservasiPembayaranController::class, 'uploadBukti'])->name('reservasis.pembayaran.upload');
    Route::post('reservasis/{reservasi}/pembayaran', [ReservasiPembayaranController::class, 'store'])->name('reservasis.pembayaran.store');
    Route::patch('reservasis/{reservasi}/pembayaran/verify', [ReservasiPembayaranController::class, 'verify'])->name('reservasis.pembayaran.verify');
    Route::patch('reservasis/{reservasi}/pembayaran/reject', [ReservasiPembayaranController::class, 'reject'])->name('reservasis.pembayaran.reject');
    Route::patch('reservasis/{reservasi}/pembayaran/lunaskan', [ReservasiPembayaranController::class, 'lunaskan'])->name('reservasis.pembayaran.lunaskan');

    Route::get('pemesanan/propertis', [ReservasiStaffController::class, 'propertiList'])->name('reservasis.propertis');
    Route::get('pemesanan/create', [ReservasiStaffController::class, 'create'])->name('reservasis.create');

    Route::get('reservasis/staff/create', [ReservasiStaffController::class, 'create'])->name('reservasis.staff.create');
    Route::post('reservasis/staff', [ReservasiStaffController::class, 'store'])->name('reservasis.staff.store');

    Route::get('data-tamu', [DataUserController::class, 'indextamu'])->name('data-tamu.index');
    Route::get('data-karyawan', [DataUserController::class, 'indexkaryawan'])->name('data-karyawan.index');
});

Route::middleware(['auth', 'role:tamu'])->group(function () {
    // Katalog semua properti untuk tamu
    Route::get('/reservasi-tamu', [ReservasiTamuController::class, 'katalog'])->name('reservasi.tamu.katalog');

    // Form buat reservasi tamu
    Route::get('/reservasi-tamu/create/{properti}', [ReservasiTamuController::class, 'create'])->name('reservasi.tamu.create');

    // Simpan reservasi tamu
    Route::post('/reservasi-tamu', [ReservasiTamuController::class, 'store'])->name('reservasi.tamu.store');

    // Riwayat reservasi tamu
    Route::get('/riwayat-tamu', [ReservasiTamuController::class, 'riwayat'])->name('reservasi.tamu.riwayat');

    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/reservasi/tamu/create', [ReservasiTamuController::class, 'create'])->name('tamu.reservasi.create');
    Route::post('/reservasi/tamu', [ReservasiTamuController::class, 'store'])->name('tamu.reservasi.store');

    Route::get('/riwayat', [RiwayatTamuController::class, 'index'])->name('tamu.riwayat.index');
    Route::get('/riwayat/{reservasi}', [RiwayatTamuController::class, 'show'])->name('tamu.riwayat.show');
    Route::patch('/riwayat/{reservasi}/upload-bukti', [RiwayatTamuController::class, 'uploadBukti'])->name('tamu.riwayat.upload-bukti');
    Route::patch('/tamu/riwayat/{reservasi}/cancel', [RiwayatTamuController::class, 'cancel'])->name('tamu.riwayat.cancel');

    
});

Route::middleware(['auth', 'role:supervisor|stafresepsionis|tamu'])->group(function () {
    Route::get('/tamu/riwayat/{reservasi}/invoice', [RiwayatTamuController::class, 'downloadInvoice'])->name('tamu.riwayat.invoice');
});

require __DIR__.'/auth.php';
