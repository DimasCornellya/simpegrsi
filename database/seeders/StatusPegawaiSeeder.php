<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusPegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('status_pegawai')->insert([
            ['id_status_pegawai' => 1, 'nama_status_pegawai' => 'Pegawai Tetap'],
            ['id_status_pegawai' => 2, 'nama_status_pegawai' => 'Pegawai Kontrak'],
            ['id_status_pegawai' => 3, 'nama_status_pegawai' => 'Pegawai Harian Lepas'],
            ['id_status_pegawai' => 4, 'nama_status_pegawai' => 'Pensiun'],
            ['id_status_pegawai' => 5, 'nama_status_pegawai' => 'Pegawai Mitra'],
            ['id_status_pegawai' => 6, 'nama_status_pegawai' => 'Meninggal'],
        ]);
    }
}
