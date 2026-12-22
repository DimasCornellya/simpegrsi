<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgamaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('agama')->insert([
            ['id_agama' => 1, 'nama_agama' => 'Islam'],
            ['id_agama' => 2, 'nama_agama' => 'Kristen'],
            ['id_agama' => 3, 'nama_agama' => 'Katolik'],
            ['id_agama' => 4, 'nama_agama' => 'Hindu'],
            ['id_agama' => 5, 'nama_agama' => 'Budha'],
            ['id_agama' => 6, 'nama_agama' => 'Konghucu'],
        ]);
    }
}
