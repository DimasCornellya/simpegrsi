<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HonorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jenis_honor')->insert([
            [
            'id_jenis_honor' => 1,
            'nama_jenis_honor' => 'Remunerasi',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_jenis_honor' => 2,
            'nama_jenis_honor' => 'Pelayanan Medis',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_jenis_honor' => 3,
            'nama_jenis_honor' => 'Honor Tim BPJS',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_jenis_honor' => 4,
            'nama_jenis_honor' => 'Honor Jaga Ruangan',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_jenis_honor' => 5,
            'nama_jenis_honor' => 'Honor Perujuk',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_jenis_honor' => 6,
            'nama_jenis_honor' => 'Honor Lembur',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_jenis_honor' => 7,
            'nama_jenis_honor' => 'Honor Karyawan Mitra',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ]
        ]);
    }
}
