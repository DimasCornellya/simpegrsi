<?php
namespace App\Filament\Resources\InsentifBulananResource\Pages;

use App\Filament\Resources\InsentifBulananResource;
use App\Models\InsentifBulanan;
use EightyNine\ExcelImport\ExcelImportAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ListInsentifBulanans extends ListRecords {
    protected static string $resource = InsentifBulananResource::class;

    protected function getHeaderActions(): array {
        return [
            Action::make('downloadContoh')
                ->label('Contoh Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    return response()->download(public_path('templates/template_import_insentif.xlsx'));
                }),

            ExcelImportAction::make()
                ->label('Import Excel')
                ->color("primary")
                ->icon('heroicon-o-cloud-arrow-up')
                ->processCollectionUsing(function (string $model, Collection $collection) {
                    foreach ($collection as $row) {
                        if (empty($row['no_induk']) || empty($row['periode']) || ! isset($row['jumlah_insentif_bruto'])) {
                            continue;
                        }
                        
                        $periodeValue = $row['periode'];
                        $formattedDate = null;

                        if (is_numeric($periodeValue)) {
                            $formattedDate = Date::excelToDateTimeObject($periodeValue)->format('Y-m-d');
                        } else {
                            try {
                                $formattedDate = \Carbon\Carbon::parse($periodeValue)->format('Y-m-d');
                            } catch (\Exception $e) {
                                continue;
                            }
                        }

                        InsentifBulanan::updateOrCreate(
                            [
                                'no_induk' => $row['no_induk'],
                                'periode'  => $formattedDate,
                            ],
                            [
                                'jumlah_insentif_bruto' => $row['jumlah_insentif_bruto'],
                                'status'                => 'Draft',
                            ]
                        );
                    }
                }),

            // Actions\CreateAction::make()
        ];
    }
}