<?php

namespace App\Filament\Imports;

use App\Models\InsentifBulanan;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Models\Import;

class InsentifBulananImport extends Importer
{
    protected static ?string $model = InsentifBulanan::class;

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
                ->rules(['required', 'date']),
            ImportColumn::make('jumlah_insentif_bruto')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): ?InsentifBulanan
    {
         return InsentifBulanan::firstOrNew([
            'no_induk' => $this->data['no_induk'],
            'periode' => $this->data['periode'],
         ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Impor insentif bulanan Anda telah selesai dan ' . number_format($import->successful_rows) . ' baris berhasil diimpor.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' baris gagal diimpor.';
        }

        return $body;
    }
}