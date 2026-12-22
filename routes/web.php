<?php

use App\Http\Controllers\PegawaiPDFController;
use App\Http\Controllers\SlipGajiController;
use App\Http\Controllers\SlipInsentifController;
use App\Http\Controllers\SlipHonorController;
use App\Http\Controllers\SlipThrController;
use App\Http\Controllers\PenilaianKinerjaController;
use Illuminate\Support\Facades\Route;

Route::get('/pegawais/{id}/export-pdf', [PegawaiPDFController::class, 'exportPdf'])->name('pegawai.export.pdf');

Route::get('/slip-gaji/{id}/cetak', [SlipGajiController::class, 'cetak'])->name('slip-gaji.cetak');

Route::get('/slip-insentif/{id}/cetak', [SlipInsentifController::class, 'cetak'])->name('slip-insentif.cetak');

Route::get('/slip-honor/{id}/cetak', [SlipHonorController::class, 'cetak'])->name('slip-honor.cetak');

Route::get('/slip-thr/{id}/cetak', [SlipThrController::class, 'cetak'])->name('slip-thr.cetak');

Route::get('/penilaian/{penilaianKinerja}/print', [PenilaianKinerjaController::class, 'print'])->name('penilaian.print')->middleware('auth');

//route login
Route::get('/login', function () {
    return redirect()->route('filament.admin.auth.login');
});

Route::get('/', function () {
    return redirect()->route('filament.admin.auth.login');
});
