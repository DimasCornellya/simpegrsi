<?php

use App\Http\Controllers\AgamaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataDiriPegawaiController;
use App\Http\Controllers\DokumenKepegawaianController;
use App\Http\Controllers\GajiPokokController;
use App\Http\Controllers\HonorBulananController;
use App\Http\Controllers\InsentifBulananController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PegawaiPDFController;
use App\Http\Controllers\PemetaanPenilaiController;
use App\Http\Controllers\PenilaianKinerjaController;
use App\Http\Controllers\PenilaianSayaController;
use App\Http\Controllers\PotonganHonorPegawaiController;
use App\Http\Controllers\PotonganInsentifPegawaiController;
use App\Http\Controllers\PotonganPegawaiController;
use App\Http\Controllers\Pph21BulananController;
use App\Http\Controllers\RiwayatBenefitController;
use App\Http\Controllers\RiwayatGajiController;
use App\Http\Controllers\SasaranKinerjaController;
use App\Http\Controllers\SlipGajiController;
use App\Http\Controllers\SlipHonorController;
use App\Http\Controllers\SlipInsentifController;
use App\Http\Controllers\SlipThrController;
use App\Http\Controllers\ProsesGajiController;
use App\Http\Controllers\ProsesHonorController;
use App\Http\Controllers\ProsesInsentifController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SinkronisasiPresensiController;
use App\Http\Controllers\ThrTahunanController;
use App\Http\Controllers\TunjanganPegawaiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerifikasiPenilaianController;
use Illuminate\Support\Facades\Route;

Route::get('/pegawais/{id}/export-pdf', [PegawaiPDFController::class, 'exportPdf'])->name('pegawai.export.pdf')->middleware('auth');

Route::get('/slip-gaji/{id}/cetak', [SlipGajiController::class, 'cetak'])->name('slip-gaji.cetak')->middleware('auth');

Route::get('/slip-insentif/{id}/cetak', [SlipInsentifController::class, 'cetak'])->name('slip-insentif.cetak')->middleware('auth');

Route::get('/slip-honor/{id}/cetak', [SlipHonorController::class, 'cetak'])->name('slip-honor.cetak')->middleware('auth');

Route::get('/slip-thr/{id}/cetak', [SlipThrController::class, 'cetak'])->name('slip-thr.cetak')->middleware('auth');

Route::get('/penilaian/{penilaianKinerja}/print', [PenilaianKinerjaController::class, 'print'])->name('penilaian.print')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/data-diri', [DataDiriPegawaiController::class, 'index'])->name('data-diri.index');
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
    foreach (['potongan-pegawai' => PotonganPegawaiController::class, 'potongan-honor-pegawai' => PotonganHonorPegawaiController::class, 'potongan-insentif-pegawai' => PotonganInsentifPegawaiController::class] as $path => $controller) {
        Route::get("/{$path}", [$controller, 'index'])->name("{$path}.index");
        Route::post("/{$path}", [$controller, 'store'])->name("{$path}.store");
        Route::put("/{$path}/{id}", [$controller, 'update'])->name("{$path}.update");
        Route::delete("/{$path}/{id}", [$controller, 'destroy'])->name("{$path}.destroy");
    }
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
    foreach (['bidang', 'jabatan', 'ruangan', 'status-pegawai', 'jenjang-pendidikan', 'profesi', 'kategori-berkas', 'tunjangan', 'jenis-honor', 'potongan', 'jenis-potongan-honor', 'potongan-insentif'] as $lookup) {
        Route::get('/'.$lookup, fn () => app(LookupController::class)->index($lookup))->name($lookup.'.index');
        Route::post('/'.$lookup, fn (\Illuminate\Http\Request $request) => app(LookupController::class)->store($request, $lookup))->name($lookup.'.store');
        Route::put('/'.$lookup.'/{id}', fn (\Illuminate\Http\Request $request, string $id) => app(LookupController::class)->update($request, $lookup, $id))->name($lookup.'.update');
        Route::delete('/'.$lookup.'/{id}', fn (string $id) => app(LookupController::class)->destroy($lookup, $id))->name($lookup.'.destroy');
    }
});

Route::middleware('auth')->prefix('potongan')->name('pph21.')->group(function () {
    Route::get('/pph21', [Pph21BulananController::class, 'index'])->name('index');
    Route::post('/pph21', [Pph21BulananController::class, 'store'])->name('store');
    Route::put('/pph21/{pph21Bulanan}', [Pph21BulananController::class, 'update'])->name('update');
    Route::delete('/pph21/{pph21Bulanan}', [Pph21BulananController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/thr', [ThrTahunanController::class, 'index'])->name('thr.index');
    Route::post('/thr', [ThrTahunanController::class, 'store'])->name('thr.store');
    Route::put('/thr/{thrTahunan}', [ThrTahunanController::class, 'update'])->name('thr.update');
    Route::delete('/thr/{thrTahunan}', [ThrTahunanController::class, 'destroy'])->name('thr.destroy');

    Route::get('/honor', [HonorBulananController::class, 'index'])->name('honor.index');
    Route::post('/honor', [HonorBulananController::class, 'store'])->name('honor.store');
    Route::put('/honor/{honorBulanan}', [HonorBulananController::class, 'update'])->name('honor.update');
    Route::delete('/honor/{honorBulanan}', [HonorBulananController::class, 'destroy'])->name('honor.destroy');

    Route::get('/insentif', [InsentifBulananController::class, 'index'])->name('insentif.index');
    Route::post('/insentif', [InsentifBulananController::class, 'store'])->name('insentif.store');
    Route::put('/insentif/{insentifBulanan}', [InsentifBulananController::class, 'update'])->name('insentif.update');
    Route::delete('/insentif/{insentifBulanan}', [InsentifBulananController::class, 'destroy'])->name('insentif.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
    Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
    Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('pengguna.update');
    Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('pengguna.destroy');

    Route::get('/peran', [RoleController::class, 'index'])->name('peran.index');
    Route::post('/peran', [RoleController::class, 'store'])->name('peran.store');
    Route::put('/peran/{role}', [RoleController::class, 'update'])->name('peran.update');
    Route::delete('/peran/{role}', [RoleController::class, 'destroy'])->name('peran.destroy');

    Route::get('/pengaturan', [SettingController::class, 'edit'])->name('pengaturan.edit');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/proses-gaji', [ProsesGajiController::class, 'index'])->name('proses-gaji.index');
    Route::post('/proses-gaji', [ProsesGajiController::class, 'save'])->name('proses-gaji.save');
});

Route::middleware('auth')->group(function () {
    Route::get('/proses-honor', [ProsesHonorController::class, 'index'])->name('proses-honor.index');
    Route::post('/proses-honor', [ProsesHonorController::class, 'finalize'])->name('proses-honor.finalize');
    Route::get('/proses-insentif', [ProsesInsentifController::class, 'index'])->name('proses-insentif.index');
    Route::post('/proses-insentif', [ProsesInsentifController::class, 'finalize'])->name('proses-insentif.finalize');
});

Route::middleware('auth')->group(function () {
    Route::get('/sinkronisasi-presensi', [SinkronisasiPresensiController::class, 'index'])->name('sinkronisasi-presensi.index');
    Route::post('/sinkronisasi-presensi', [SinkronisasiPresensiController::class, 'save'])->name('sinkronisasi-presensi.save');
});

Route::middleware('auth')->group(function () {
    Route::get('/penilaian-saya', [PenilaianSayaController::class, 'index'])->name('penilaian-saya.index');
    Route::put('/penilaian-saya/{penilaianKinerja}/sanggah', [PenilaianSayaController::class, 'sanggah'])->name('penilaian-saya.sanggah');
    Route::get('/verifikasi-penilaian', [VerifikasiPenilaianController::class, 'index'])->name('verifikasi-penilaian.index');
    Route::put('/verifikasi-penilaian/{penilaianKinerja}', [VerifikasiPenilaianController::class, 'verify'])->name('verifikasi-penilaian.verify');
});

//route login
Route::get('/login', function () {
    return redirect()->route('filament.admin.auth.login');
});

Route::get('/', function () {
    return redirect()->route('filament.admin.auth.login');
});
