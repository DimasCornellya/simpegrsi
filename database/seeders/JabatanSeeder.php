<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jabatan')->insert([
            ['id_jabatan' => 1, 'nama_jabatan' => 'DIREKTUR'],
            ['id_jabatan' => 2, 'nama_jabatan' => 'KEPALA BAGIAN UMUM DAN KEUANGAN'],
            ['id_jabatan' => 3, 'nama_jabatan' => 'KEPALA BIDANG PELAYANAN MEDIS'],
            ['id_jabatan' => 4, 'nama_jabatan' => 'KEPALA BIDANG KEPERAWATAN'],
            ['id_jabatan' => 5, 'nama_jabatan' => 'KEPALA BIDANG PENUNJANG MEDIS DAN NON MEDIS'],
            ['id_jabatan' => 6, 'nama_jabatan' => 'KEPALA INSTALASI'],
            ['id_jabatan' => 7, 'nama_jabatan' => 'KEPALA SUB BAGIAN'],
            ['id_jabatan' => 8, 'nama_jabatan' => 'KEPALA RUANG'],
            ['id_jabatan' => 9, 'nama_jabatan' => 'KOORDINATOR'],
            ['id_jabatan' => 10, 'nama_jabatan' => 'STAFF'],
        ]);
    }
}
