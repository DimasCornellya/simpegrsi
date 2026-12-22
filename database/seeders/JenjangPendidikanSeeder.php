<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class JenjangPendidikanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $jenjangPendidikan = [
            ['nama_jenjang_pendidikan' => 'SMA/MA'],
            ['nama_jenjang_pendidikan' => 'SMK'],
            ['nama_jenjang_pendidikan' => 'D1'],
            ['nama_jenjang_pendidikan' => 'D2'],
            ['nama_jenjang_pendidikan' => 'D3'],
            ['nama_jenjang_pendidikan' => 'D4'],
            ['nama_jenjang_pendidikan' => 'S1'],
            ['nama_jenjang_pendidikan' => 'S2'],
            ['nama_jenjang_pendidikan' => 'S3'],
        ];
        
        foreach ($jenjangPendidikan as &$jenjang) {
            $jenjang['created_at'] = Carbon::now();
            $jenjang['updated_at'] = Carbon::now();
        }

        DB::table('jenjang_pendidikan')->insert($jenjangPendidikan);
    }
}