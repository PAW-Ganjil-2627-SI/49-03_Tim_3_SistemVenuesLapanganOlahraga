<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Api\InstrukturApiController;
use App\Http\Controllers\Api\LapanganApiController;
use App\Http\Controllers\Api\PenyewaanApiController;
use App\Http\Controllers\InstrukturController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:6,1')->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->middleware('records.view')->name('admin.logout');

Route::get('/alat', [PenyewaanController::class, 'ketersediaan'])->name('alat.index');
Route::get('/sewa/create', [PenyewaanController::class, 'create'])->name('sewa.create');
Route::post('/sewa', [PenyewaanController::class, 'store'])->name('sewa.store');
Route::get('/booking', [PenyewaanController::class, 'index'])->name('booking.index');

Route::middleware('records.view')->group(function (): void {
    Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
    Route::get('/', [InstrukturController::class, 'index'])->name('instruktur.index');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/create/{id}', [PesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesanan/{id}', [PesananController::class, 'store'])->name('pesanan.store');
    Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');
    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');
});

Route::middleware('admin')->group(function (): void {
    Route::put('/booking/{penyewaan}', [PenyewaanController::class, 'update'])->name('booking.update');
    Route::delete('/booking/{penyewaan}', [PenyewaanController::class, 'destroy'])->name('booking.destroy');

    Route::post('/lapangan', [LapanganController::class, 'store'])->name('lapangan.store');
    Route::get('/lapangan/{id}/edit', [LapanganController::class, 'edit'])->name('lapangan.edit');
    Route::put('/lapangan/{id}', [LapanganController::class, 'update'])->name('lapangan.update');
    Route::delete('/lapangan/{id}', [LapanganController::class, 'destroy'])->name('lapangan.destroy');

    Route::post('/instruktur', [InstrukturController::class, 'store'])->name('instruktur.store');
    Route::put('/instruktur/{instruktur}', [InstrukturController::class, 'update'])->name('instruktur.update');
    Route::delete('/instruktur/{instruktur}', [InstrukturController::class, 'destroy'])->name('instruktur.destroy');
});

Route::get('/api/venues', function () {
    return \App\Models\Lapangan::all();
});

Route::prefix('api')->group(function () {
    Route::prefix('instruktur')->name('api.instruktur.')->group(function (): void {
        Route::middleware('records.view')->group(function (): void {
            Route::get('/', [InstrukturApiController::class, 'index'])->name('index');
            Route::get('/{id}', [InstrukturApiController::class, 'show'])->name('show');
        });

        Route::middleware('admin')->group(function (): void {
            Route::post('/', [InstrukturApiController::class, 'store'])->name('store');
            Route::put('/{id}', [InstrukturApiController::class, 'update'])->name('update');
            Route::patch('/{id}', [InstrukturApiController::class, 'update'])->name('patch');
            Route::delete('/{id}', [InstrukturApiController::class, 'destroy'])->name('destroy');
        });
    });

    Route::prefix('penyewaan')->name('api.penyewaan.')->group(function (): void {
        Route::get('/alat', [PenyewaanApiController::class, 'katalog'])->name('alat');

        Route::middleware('records.view')->group(function (): void {
            Route::get('/', [PenyewaanApiController::class, 'index'])->name('index');
            Route::get('/{penyewaan}', [PenyewaanApiController::class, 'show'])->name('show');
        });

        Route::middleware('admin')->group(function (): void {
            Route::post('/', [PenyewaanApiController::class, 'store'])->name('store');
            Route::put('/{penyewaan}', [PenyewaanApiController::class, 'update'])->name('update');
            Route::patch('/{penyewaan}', [PenyewaanApiController::class, 'update'])->name('patch');
            Route::delete('/{penyewaan}', [PenyewaanApiController::class, 'destroy'])->name('destroy');
        });
    });

    Route::get('/lapangan', [LapanganApiController::class, 'index']);
    Route::get('/lapangan/{id}', [LapanganApiController::class, 'show']);
    Route::post('/lapangan', [LapanganApiController::class, 'store']);
    Route::put('/lapangan/{id}', [LapanganApiController::class, 'update']);
    Route::delete('/lapangan/{id}', [LapanganApiController::class, 'destroy']);
});