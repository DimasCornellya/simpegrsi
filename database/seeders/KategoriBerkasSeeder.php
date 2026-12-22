<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriBerkasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kategori_berkas')->insert([
            ['id_kategori_berkas' => 1, 'nama_kategori_berkas' => 'Berkas Lamaran Pekerjaan'],
            ['id_kategori_berkas' => 2, 'nama_kategori_berkas' => 'Berkas Pendidikan'],
            ['id_kategori_berkas' => 3, 'nama_kategori_berkas' => 'Data Diri / Keluarga'],
            ['id_kategori_berkas' => 4, 'nama_kategori_berkas' => 'Surat Karyawan / Perjanjian Kerja'],
            ['id_kategori_berkas' => 5, 'nama_kategori_berkas' => 'Kartu - Kartu'],
            ['id_kategori_berkas' => 6, 'nama_kategori_berkas' => 'Penilaian Kerja'],
            ['id_kategori_berkas' => 7, 'nama_kategori_berkas' => 'Berkas Kompetensi'],
            ['id_kategori_berkas' => 8, 'nama_kategori_berkas' => 'Sertifikat'],
        ]);
    }
}
