<?php

use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\StrukTransaksiController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('menu.index');
    })->name('dashboard');

    // Menu routes
    Route::resource('menu', MenuController::class);

    // Pesanan routes
    Route::resource('pesanan', PesananController::class);

    // Meja routes
    Route::resource('meja', MejaController::class);

    // BahanBaku routes
    Route::resource('bahanbaku', BahanBakuController::class);

    // LaporanKeuangan routes
    Route::resource('laporankeuangan', LaporanKeuanganController::class);
    Route::get('laporankeuangan/export-csv', [LaporanKeuanganController::class, 'exportCsv'])->name('laporankeuangan.export-csv');

    // Transaksi routes
    Route::resource('transaksi', TransaksiController::class);
    Route::post('transaksi/{id}/confirm-qris', [TransaksiController::class, 'confirmQris'])->name('transaksi.confirm-qris');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
