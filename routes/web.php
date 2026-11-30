<?php

use App\Http\Controllers\InventarisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InventarisController::class, 'index'])->name('inventaris.index');
Route::get('/alat', [InventarisController::class, 'index'])->name('alat.index');
Route::post('/alat', [InventarisController::class, 'storeAlat'])->name('alat.store');
Route::post('/peminjaman', [InventarisController::class, 'storePeminjaman'])->name('peminjaman.store');
Route::patch('/peminjaman/{peminjaman}/kembalikan', [InventarisController::class, 'kembalikan'])->name('peminjaman.kembalikan');