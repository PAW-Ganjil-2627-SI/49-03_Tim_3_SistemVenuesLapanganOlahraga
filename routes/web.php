<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\InstrukturController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:6,1')->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->middleware('admin')->name('admin.logout');

Route::middleware('admin')->group(function (): void {
    Route::get('/', [InstrukturController::class, 'index'])->name('instruktur.index');
    Route::post('/instruktur', [InstrukturController::class, 'store'])->name('instruktur.store');
    Route::put('/instruktur/{instruktur}', [InstrukturController::class, 'update'])->name('instruktur.update');
    Route::delete('/instruktur/{instruktur}', [InstrukturController::class, 'destroy'])->name('instruktur.destroy');
});
