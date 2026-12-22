<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PotonganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $potongan = [
            ['nama_potongan' => 'Simpanan Wajib KOP', 'default_jumlah' => 50000],
            ['nama_potongan' => 'Kupon Belanja', 'default_jumlah' => 30000],
            ['nama_potongan' => 'SP Panjang', 'default_jumlah' => 0],
            ['nama_potongan' => 'SP Pendek', 'default_jumlah' => 0],
            ['nama_potongan' => 'SP Pendidikan', 'default_jumlah' => 0],
            ['nama_potongan' => 'BPD', 'default_jumlah' => 0],
            ['nama_potongan' => 'BRI', 'default_jumlah' => 0],
            ['nama_potongan' => 'DPLK BNI', 'default_jumlah' => 0],
            ['nama_potongan' => 'PPNI', 'default_jumlah' => 0],
            ['nama_potongan' => 'IDI', 'default_jumlah' => 0],
            ['nama_potongan' => 'Kas Dokter', 'default_jumlah' => 0],
            ['nama_potongan' => 'PPH PS 21', 'default_jumlah' => 0],
            ['nama_potongan' => 'Iuran SPRSI', 'default_jumlah' => 0],
            ['nama_potongan' => 'Tabungan Kurban', 'default_jumlah' => 0],
            ['nama_potongan' => 'Sedekah UPZ', 'default_jumlah' => 0],
        ];

        DB::table('potongan')->insert($potongan);
    }
}
