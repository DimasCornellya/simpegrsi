<?php
// app/Filament/Imports/HonorBulananImport.php

namespace App\Filament\Imports;

use App\Models\HonorBulanan;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class HonorBulananImport extends Importer
{
    protected static ?string $model = HonorBulanan::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('no_induk')
                ->requiredMapping()
                ->rules(['required', 'exists:pegawai,no_induk']),

            ImportColumn::make('periode')
                ->requiredMapping()
                ->rules(['required']), // Validasi 'date' bisa menyebabkan masalah dengan format angka Excel

            ImportColumn::make('jumlah_honor_bruto')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): ?HonorBulanan
    {
        // Konversi tanggal dari format angka Excel
        $periodeValue = $this->data['periode'];
        if (is_numeric($periodeValue)) {
            $periode = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($periodeValue)->format('Y-m-d');
        } else {
            $periode = \Carbon\Carbon::parse($periodeValue)->format('Y-m-d');
        }

        // Ambil ID Jenis Honor dari data kustom yang kita kirim dari Aksi
        $jenisHonorId = $this->options['id_jenis_honor'];

        $record = HonorBulanan::firstOrNew([
            'id_jenis_honor' => $jenisHonorId,
            'no_induk' => $this->data['no_induk'],
            'periode' => $periode,
        ]);

        // Isi jumlah bruto dan set status
        $record->jumlah_honor_bruto = $this->data['jumlah_honor_bruto'];
        $record->status = 'Draft';

        return $record;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $successfulRows = number_format($import->successful_rows);
        $body = "Impor honor selesai. {$successfulRows} baris berhasil diimpor.";
        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' baris gagal diimpor.';
        }
        return $body;
    }
}