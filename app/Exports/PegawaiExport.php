<?php

namespace App\Exports;

use App\Models\Pegawai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PegawaiExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Pegawai::with(['agamaPilihan', 'jabatan', 'statusPegawai', 'ruangan'])->orderBy('nama_lengkap')->get();
    }

    public function headings(): array
    {
        return ['Nomor Induk Pegawai', 'NIK', 'Nama Lengkap', 'Jenis Kelamin', 'Kota Kelahiran', 'Tanggal Lahir', 'Agama', 'Status Pernikahan', 'Alamat', 'Kode Pos', 'Telepon', 'Email', 'NPWP', 'Pendidikan Terakhir', 'Jabatan', 'TMT', 'Status Pegawai', 'Ruangan'];
    }

    public function map($pegawai): array
    {
        return [$pegawai->no_induk, $pegawai->nik, $pegawai->nama_lengkap, $pegawai->jk, $pegawai->kab_lahir, $pegawai->tgl_lahir, $pegawai->agamaPilihan?->nama_agama, ['M' => 'Menikah', 'BM' => 'Belum Menikah', 'JD' => 'Janda/Duda'][$pegawai->status_pernikahan] ?? $pegawai->status_pernikahan, $pegawai->alamat, $pegawai->kode_pos, $pegawai->telepon, $pegawai->email, $pegawai->npwp, $pegawai->pend_terakhir, $pegawai->jabatan?->nama_jabatan, $pegawai->tmt, $pegawai->statusPegawai?->nama_status_pegawai, $pegawai->ruangan?->nama_ruangan];
    }
}
