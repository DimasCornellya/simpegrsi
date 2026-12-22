<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterSasaranKinerja;

class MasterSasaranKinerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_kinerja' => 'KINERJA UMUM (RS)',
                'bobot' => 20,
            ],
            [
                'nama_kinerja' => 'KINERJA ISLAMI',
                'bobot' => 10,
            ],
            [
                'nama_kinerja' => 'KINERJA UNIT (KUALITATIF)',
                'bobot' => 30,
            ],
            [
                'nama_kinerja' => 'KINERJA KHUSUS KUANTITATIF',
                'bobot' => 40,
            ],
        ];

        foreach ($data as $item) {
            MasterSasaranKinerja::updateOrCreate(
                ['nama_kinerja' => $item['nama_kinerja']],
                ['bobot' => $item['bobot']]
            );
        }
    }
}