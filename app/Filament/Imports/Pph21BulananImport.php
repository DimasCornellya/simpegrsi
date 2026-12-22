<?php

namespace App\Filament\Imports;

use App\Models\Pph21Bulanan;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class Pph21BulananImport extends Importer
{
    protected static ?string $model = Pph21Bulanan::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('no_induk')
                ->requiredMapping()
                ->rules(['required', 'exists:pegawai,no_induk']),

            ImportColumn::make('nama_lengkap')
                ->ignore(),

            ImportColumn::make('periode')
                ->requiredMapping()
                ->rules(['required']),

            ImportColumn::make('jumlah_pph21')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): ?Pph21Bulanan
    {
        $periodeValue = $this->data['periode'];
        if (is_numeric($periodeValue)) {
            $periode = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($periodeValue)->format('Y-m-d');
        } else {
            $periode = \Carbon\Carbon::parse($periodeValue)->format('Y-m-d');
        }

        $record = Pph21Bulanan::firstOrNew([
            'no_induk' => $this->data['no_induk'],
            'periode'  => $periode,
        ]);

        $record->jumlah_pph21 = $this->data['jumlah_pph21'];

        return $record;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Impor PPh 21 Anda telah selesai dan ' . number_format($import->successful_rows) . ' baris berhasil diimpor.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' baris gagal diimpor.';
        }

        return $body;
    }
}