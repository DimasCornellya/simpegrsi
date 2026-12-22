<?php

use App\Http\Controllers\AgamaController;
use App\Http\Controllers\DokumenKepegawaianController;
use App\Http\Controllers\GajiPokokController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PegawaiPDFController;
use App\Http\Controllers\PemetaanPenilaiController;
use App\Http\Controllers\PenilaianKinerjaController;
use App\Http\Controllers\PotonganController;
use App\Http\Controllers\PotonganPegawaiController;
use App\Http\Controllers\RiwayatBenefitController;
use App\Http\Controllers\RiwayatGajiController;
use App\Http\Controllers\SasaranKinerjaController;
use App\Http\Controllers\SlipGajiController;
use App\Http\Controllers\SlipHonorController;
use App\Http\Controllers\SlipInsentifController;
use App\Http\Controllers\SlipThrController;
use App\Http\Controllers\TunjanganPegawaiController;
use Illuminate\Support\Facades\Route;

Route::get('/pegawais/{id}/export-pdf', [PegawaiPDFController::class, 'exportPdf'])->name('pegawai.export.pdf')->middleware('auth');

Route::get('/slip-gaji/{id}/cetak', [SlipGajiController::class, 'cetak'])->name('slip-gaji.cetak')->middleware('auth');

Route::get('/slip-insentif/{id}/cetak', [SlipInsentifController::class, 'cetak'])->name('slip-insentif.cetak')->middleware('auth');

Route::get('/slip-honor/{id}/cetak', [SlipHonorController::class, 'cetak'])->name('slip-honor.cetak')->middleware('auth');

Route::get('/slip-thr/{id}/cetak', [SlipThrController::class, 'cetak'])->name('slip-thr.cetak')->middleware('auth');

Route::get('/penilaian/{penilaianKinerja}/print', [PenilaianKinerjaController::class, 'print'])->name('penilaian.print')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/riwayat-gaji-saya', [RiwayatGajiController::class, 'index'])->name('riwayat-gaji-saya.index');
    Route::get('/riwayat-honor-saya', [RiwayatBenefitController::class, 'honor'])->name('riwayat-honor-saya.index');
    Route::get('/riwayat-insentif-saya', [RiwayatBenefitController::class, 'insentif'])->name('riwayat-insentif-saya.index');
    Route::get('/riwayat-thr-saya', [RiwayatBenefitController::class, 'thr'])->name('riwayat-thr-saya.index');
});

Route::middleware('auth')->prefix('master-data')->name('master-data.')->group(function () {
    Route::get('/gaji-pokok', [GajiPokokController::class, 'index'])->name('gaji-pokok.index');
    Route::post('/gaji-pokok', [GajiPokokController::class, 'store'])->name('gaji-pokok.store');
    Route::put('/gaji-pokok/{gajiPokok}', [GajiPokokController::class, 'update'])->name('gaji-pokok.update');
    Route::delete('/gaji-pokok/{gajiPokok}', [GajiPokokController::class, 'destroy'])->name('gaji-pokok.destroy');
    Route::get('/potongan', [PotonganController::class, 'index'])->name('potongan.index');
    Route::post('/potongan', [PotonganController::class, 'store'])->name('potongan.store');
    Route::put('/potongan/{potongan}', [PotonganController::class, 'update'])->name('potongan.update');
    Route::delete('/potongan/{potongan}', [PotonganController::class, 'destroy'])->name('potongan.destroy');
    Route::get('/potongan-pegawai', [PotonganPegawaiController::class, 'index'])->name('potongan-pegawai.index');
    Route::post('/potongan-pegawai', [PotonganPegawaiController::class, 'store'])->name('potongan-pegawai.store');
    Route::put('/potongan-pegawai/{potonganPegawai}', [PotonganPegawaiController::class, 'update'])->name('potongan-pegawai.update');
    Route::delete('/potongan-pegawai/{potonganPegawai}', [PotonganPegawaiController::class, 'destroy'])->name('potongan-pegawai.destroy');
    Route::get('/tunjangan-pegawai', [TunjanganPegawaiController::class, 'index'])->name('tunjangan-pegawai.index');
    Route::post('/tunjangan-pegawai', [TunjanganPegawaiController::class, 'store'])->name('tunjangan-pegawai.store');
    Route::put('/tunjangan-pegawai/{tunjanganPegawai}', [TunjanganPegawaiController::class, 'update'])->name('tunjangan-pegawai.update');
    Route::delete('/tunjangan-pegawai/{tunjanganPegawai}', [TunjanganPegawaiController::class, 'destroy'])->name('tunjangan-pegawai.destroy');
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/{pegawai}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/{pegawai}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{pegawai}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
    Route::get('/pegawai/export', [PegawaiController::class, 'export'])->name('pegawai.export');
    Route::post('/pegawai/{pegawai}/relations/{relation}', [PegawaiController::class, 'saveRelation'])->name('pegawai.relations.store');
    Route::delete('/pegawai/{pegawai}/relations/{relation}/{id}', [PegawaiController::class, 'deleteRelation'])->name('pegawai.relations.destroy');
    Route::get('/pemetaan-penilai', [PemetaanPenilaiController::class, 'index'])->name('pemetaan-penilai.index');
    Route::post('/pemetaan-penilai', [PemetaanPenilaiController::class, 'store'])->name('pemetaan-penilai.store');
    Route::put('/pemetaan-penilai/{pemetaanPenilai}', [PemetaanPenilaiController::class, 'update'])->name('pemetaan-penilai.update');
    Route::delete('/pemetaan-penilai/{pemetaanPenilai}', [PemetaanPenilaiController::class, 'destroy'])->name('pemetaan-penilai.destroy');
    Route::get('/sasaran-kinerja', [SasaranKinerjaController::class, 'index'])->name('sasaran-kinerja.index');
    Route::post('/sasaran-kinerja', [SasaranKinerjaController::class, 'store'])->name('sasaran-kinerja.store');
    Route::put('/sasaran-kinerja/{sasaranKinerja}', [SasaranKinerjaController::class, 'update'])->name('sasaran-kinerja.update');
    Route::delete('/sasaran-kinerja/{sasaranKinerja}', [SasaranKinerjaController::class, 'destroy'])->name('sasaran-kinerja.destroy');
    Route::get('/dokumen-kepegawaian', [DokumenKepegawaianController::class, 'index'])->name('dokumen-kepegawaian.index');
    Route::post('/dokumen-kepegawaian', [DokumenKepegawaianController::class, 'store'])->name('dokumen-kepegawaian.store');
    Route::put('/dokumen-kepegawaian/{dokumenKepegawaian}', [DokumenKepegawaianController::class, 'update'])->name('dokumen-kepegawaian.update');
    Route::delete('/dokumen-kepegawaian/{dokumenKepegawaian}', [DokumenKepegawaianController::class, 'destroy'])->name('dokumen-kepegawaian.destroy');
    Route::get('/dokumen-kepegawaian/{dokumenKepegawaian}/download', [DokumenKepegawaianController::class, 'download'])->name('dokumen-kepegawaian.download');
    Route::get('/agama', [AgamaController::class, 'index'])->name('agama.index');
    Route::post('/agama', [AgamaController::class, 'store'])->name('agama.store');
    Route::put('/agama/{agama}', [AgamaController::class, 'update'])->name('agama.update');
    Route::delete('/agama/{agama}', [AgamaController::class, 'destroy'])->name('agama.destroy');
    foreach (['bidang', 'jabatan', 'ruangan', 'status-pegawai', 'jenjang-pendidikan', 'profesi', 'kategori-berkas', 'tunjangan'] as $lookup) {
        Route::get('/'.$lookup, fn () => app(LookupController::class)->index($lookup))->name($lookup.'.index');
        Route::post('/'.$lookup, fn (\Illuminate\Http\Request $request) => app(LookupController::class)->store($request, $lookup))->name($lookup.'.store');
        Route::put('/'.$lookup.'/{id}', fn (\Illuminate\Http\Request $request, string $id) => app(LookupController::class)->update($request, $lookup, $id))->name($lookup.'.update');
        Route::delete('/'.$lookup.'/{id}', fn (string $id) => app(LookupController::class)->destroy($lookup, $id))->name($lookup.'.destroy');
    }
});

//route login
Route::get('/login', function () {
    return redirect()->route('filament.admin.auth.login');
});

Route::get('/', function () {
    return redirect()->route('filament.admin.auth.login');
});
