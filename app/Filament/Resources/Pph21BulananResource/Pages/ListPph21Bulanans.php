<?php
// app/Filament/Resources/Pph21BulananResource/Pages/ListPph21Bulanans.php

namespace App\Filament\Resources\Pph21BulananResource\Pages;

use App\Filament\Resources\Pph21BulananResource;
use App\Models\Pph21Bulanan;
use EightyNine\ExcelImport\ExcelImportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Collection;

class ListPph21Bulanans extends ListRecords
{
    protected static string $resource = Pph21BulananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('downloadContoh')
                ->label('Contoh Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    return response()->download(public_path('templates/template_import_pph21.xlsx'));
                }),

            ExcelImportAction::make('import')
                ->label('Impor PPh 21')
                ->icon('heroicon-o-cloud-arrow-up')
                ->color("primary")
                ->processCollectionUsing(function (string $model, Collection $collection) {
                    foreach ($collection as $row) {
                        if (empty($row['no_induk']) || empty($row['periode']) || !isset($row['jumlah_pph21'])) {
                            continue;
                        }

                        $periodeValue = $row['periode'];
                        if (is_numeric($periodeValue)) {
                            $periode = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($periodeValue)->format('Y-m-d');
                        } else {
                            $periode = \Carbon\Carbon::parse($periodeValue)->format('Y-m-d');
                        }

                        Pph21Bulanan::updateOrCreate(
                            [
                                'no_induk' => $row['no_induk'],
                                'periode'  => $periode,
                            ],
                            [
                                'jumlah_pph21' => $row['jumlah_pph21'],
                            ]
                        );
                    }
                }),
            Actions\CreateAction::make()
             ->label('Buat PPh 21 Baru'),
        ];
    }
}