<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfesiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profesi')->insert([
            [
            'id_profesi' => 1,
            'nama_profesi' => 'DOKTER',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_profesi' => 2,
            'nama_profesi' => 'DOKTER SPESIALIS',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_profesi' => 3,
            'nama_profesi' => 'PERAWAT',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_profesi' => 4,
            'nama_profesi' => 'BIDAN',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_profesi' => 5,
            'nama_profesi' => 'APOTEKER',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
            [
            'id_profesi' => 6,
            'nama_profesi' => 'NON PROFESI',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
            ],
        ]);
    }
}
