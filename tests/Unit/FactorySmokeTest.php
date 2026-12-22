<?php

use App\Models\Agama;
use App\Models\Bidang;
use App\Models\DokumenKepegawaian;
use App\Models\GajiBulanan;
use App\Models\GajiPokok;
use App\Models\HonorBulanan;
use App\Models\InsentifBulanan;
use App\Models\ItemSasaranKinerja;
use App\Models\Jabatan;
use App\Models\JenjangPendidikan;
use App\Models\JenisHonor;
use App\Models\KategoriBerkas;
use App\Models\MasterSasaranKinerja;
use App\Models\Pegawai;
use App\Models\PemetaanPenilai;
use App\Models\PenilaianKinerja;
use App\Models\PenilaianKinerjaDetail;
use App\Models\Pph21Bulanan;
use App\Models\Potongan;
use App\Models\PotonganPegawai;
use App\Models\Profesi;
use App\Models\Ruangan;
use App\Models\SlipHonor;
use App\Models\StatusPegawai;
use App\Models\ThrTahunan;
use App\Models\Tunjangan;
use App\Models\TunjanganPegawai;
use Illuminate\Foundation\Testing\RefreshDatabase;

dataset('core factory models', [Agama::class, Bidang::class, Jabatan::class, JenjangPendidikan::class, Profesi::class, Ruangan::class, StatusPegawai::class, KategoriBerkas::class, Pegawai::class, DokumenKepegawaian::class, GajiPokok::class, Tunjangan::class, TunjanganPegawai::class, Potongan::class, PotonganPegawai::class, GajiBulanan::class, JenisHonor::class, HonorBulanan::class, SlipHonor::class, InsentifBulanan::class, Pph21Bulanan::class, ThrTahunan::class, MasterSasaranKinerja::class, ItemSasaranKinerja::class, PemetaanPenilai::class, PenilaianKinerja::class, PenilaianKinerjaDetail::class]);

uses(RefreshDatabase::class);

test('core models create records from migration-aligned factories', function (string $model) {
    $record = $model::factory()->create();
    expect($record->exists)->toBeTrue();
})->with('core factory models');
