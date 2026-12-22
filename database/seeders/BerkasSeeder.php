<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BerkasSeeder extends Seeder {
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        $kategoriBerkas = [
            'Lamaran Pekerjaan',
            'Daftar Riwayat Hidup',
            'KTP',
            'Ijazah',
            'Transkrip Nilai',
            'KK',
            'Surat Nikah / Surat Cerai',
            'Akta Kelahiran Karyawan',
            'SK dan MOU Perjanjian Kerja',
            'SK Penempatan',
            'Dokumen Kontrak',
            'SK Karywan Tetap',
            'SK Kenaikan Berkala',
            'SK Kenaikan Golongan',
            'Surat Tugas',
            'Surat Mutasi / Surat Rotasi',
            'BPJS Kesehatan',
            'BPJS Ketenagakerjaan',
            'Kartu Jaminan Pensiun',
            'NPWP',
            'STR ( Surat Tanda Register )',
            'SIP ( Surat Izin Praktik )',
            'Surat Penugasan Klinis',
            'Surat Peringatan',
            'Sertifikat',
        ];

        foreach ($kategoriBerkas as $nama) {
            DB::table('kategori_berkas')->insert([
                'nama_kategori_berkas' => $nama,
                'created_at'           => Carbon::now(),
                'updated_at'           => Carbon::now(),
            ]);
        }
    }
}