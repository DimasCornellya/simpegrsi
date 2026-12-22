<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TunjanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tunjangan')->insert([
            ['id_tunjangan' => 1, 'nama_tunjangan' => 'Struktural'],
            ['id_tunjangan' => 2, 'nama_tunjangan' => 'Fungsional'],
            ['id_tunjangan' => 3, 'nama_tunjangan' => 'Umum'],
            ['id_tunjangan' => 4, 'nama_tunjangan' => 'Sembako'],
        ]);
    }
}
