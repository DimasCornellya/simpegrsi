<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $ruangan = [
            ['id_ruangan' => 1, 'nama_ruangan' => 'IGD'],
            ['id_ruangan' => 2, 'nama_ruangan' => 'PIMPINAN RS'],
            ['id_ruangan' => 3, 'nama_ruangan' => 'TATA USAHA'],
            ['id_ruangan' => 4, 'nama_ruangan' => 'SDM DAN DIKLAT'],
            ['id_ruangan' => 5, 'nama_ruangan' => 'LABORATORIUM'],
            ['id_ruangan' => 6, 'nama_ruangan' => 'RADIOLOGI'],
            ['id_ruangan' => 7, 'nama_ruangan' => 'FARMASI'],
            ['id_ruangan' => 8, 'nama_ruangan' => 'PERBENDAHARAAN'],
            ['id_ruangan' => 9, 'nama_ruangan' => 'SIM RS'],
            ['id_ruangan' => 10, 'nama_ruangan' => 'HUMAS'],
            ['id_ruangan' => 11, 'nama_ruangan' => 'TPP RJ TPP RI'],
            ['id_ruangan' => 12, 'nama_ruangan' => 'POLIKLINIK'],
            ['id_ruangan' => 13, 'nama_ruangan' => 'FISIOTERAPI'],
            ['id_ruangan' => 14, 'nama_ruangan' => 'REKAM MEDIS'],
            ['id_ruangan' => 15, 'nama_ruangan' => 'MUZDALIFAH'],
            ['id_ruangan' => 16, 'nama_ruangan' => 'BABUSSALAM'],
            ['id_ruangan' => 17, 'nama_ruangan' => 'MINA'],
            ['id_ruangan' => 18, 'nama_ruangan' => 'SITI HAJAR'],
            ['id_ruangan' => 19, 'nama_ruangan' => 'PERINATOLOGI'],
            ['id_ruangan' => 20, 'nama_ruangan' => 'IBS'],
            ['id_ruangan' => 21, 'nama_ruangan' => 'ZAMZAM 1'],
            ['id_ruangan' => 22, 'nama_ruangan' => 'ZAMZAM 2'],
            ['id_ruangan' => 23, 'nama_ruangan' => 'ICU'],
            ['id_ruangan' => 24, 'nama_ruangan' => 'CSSD'],
            ['id_ruangan' => 25, 'nama_ruangan' => 'GIZI'],
            ['id_ruangan' => 26, 'nama_ruangan' => 'LAUNDRY'],
            ['id_ruangan' => 27, 'nama_ruangan' => 'RUMAH TANGGA'],
            ['id_ruangan' => 28, 'nama_ruangan' => 'IPSRS'],
            ['id_ruangan' => 29, 'nama_ruangan' => 'BPI'],
            ['id_ruangan' => 30, 'nama_ruangan' => 'SATPAM'],
            ['id_ruangan' => 31, 'nama_ruangan' => 'DRIVER'],
            ['id_ruangan' => 32, 'nama_ruangan' => 'AKUNTANSI'],
            ['id_ruangan' => 33, 'nama_ruangan' => 'UMUM'],
            ['id_ruangan' => 34, 'nama_ruangan' => 'HUMAS'],
            ['id_ruangan' => 35, 'nama_ruangan' => 'RAWAT INAP'],
            ['id_ruangan' => 36, 'nama_ruangan' => 'RAWAT JALAN'],
        ];

        $dataToInsert = array_map(function ($item) use ($now) {
            return array_merge($item, ['created_at' => $now, 'updated_at' => $now]);
        }, $ruangan);

        DB::table('ruangan')->insert($dataToInsert);
    }
}
