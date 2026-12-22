<?php

namespace Database\Factories;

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
use Illuminate\Database\Eloquent\Factories\Factory;


class HonorBulananFactory extends Factory { protected $model = HonorBulanan::class; public function definition(): array { return ['id_jenis_honor' => JenisHonor::factory(), 'no_induk' => Pegawai::factory(), 'periode' => fake()->date(), 'jumlah_honor_bruto' => fake()->numberBetween(0, 1000000), 'status' => 'Draft']; } }
