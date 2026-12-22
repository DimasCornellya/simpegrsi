<?php

namespace App\Filament\Exports;

use App\Models\Pegawai;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class PegawaiExporter extends Exporter
{
    protected static ?string $model = Pegawai::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('no_induk')->label('Nomor Induk Pegawai'),
            ExportColumn::make('nik')->label('NIK'),
            ExportColumn::make('nama_lengkap')->label('Nama Lengkap'),
            ExportColumn::make('jk')->label('Jenis Kelamin'),
            ExportColumn::make('kab_lahir')->label('Kota Kelahiran'),
            ExportColumn::make('tgl_lahir')->label('Tanggal Lahir'),
            ExportColumn::make('agamaPilihan.nama_agama')->label('Agama'),
            ExportColumn::make('status_pernikahan')->label('Status Pernikahan')->formatStateUsing(function ($state) {
                return match ($state) {
                    'M' => 'Menikah',
                    'BM' => 'Belum Menikah',
                    'JD' => 'Janda/Duda',
                    default => $state,
                };
            }),
            ExportColumn::make('alamat')->label('Alamat'),
            ExportColumn::make('kode_pos')->label('Kode Pos'),
            ExportColumn::make('telepon')->label('Telepon'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('npwp')->label('NPWP'),
            ExportColumn::make('pend_terakhir')->label('Pendidikan Terakhir'),
            ExportColumn::make('jabatan.nama_jabatan')->label('Jabatan'),
            ExportColumn::make('tmt')->label('TMT'),
            ExportColumn::make('statusPegawai.nama_status_pegawai')->label('Status Pegawai'),
            ExportColumn::make('ruangan.nama_ruangan')->label('Ruangan'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Ekspor pegawai Anda telah selesai dan ' . number_format($export->successful_rows) . ' ' . str('baris')->plural($export->successful_rows) . ' berhasil diekspor.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
