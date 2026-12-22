<?php
namespace App\Filament\Resources\ThrTahunanResource\Pages;

use App\Filament\Resources\ThrTahunanResource;
use App\Models\ThrTahunan;
use EightyNine\ExcelImport\ExcelImportAction;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Collection;

class ListThrTahunans extends ListRecords {

    protected static string $resource = ThrTahunanResource::class;

    protected function getHeaderActions(): array {
        return [
            Action::make('downloadContoh')
                ->label('Contoh Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    return response()->download(public_path('templates/template_import_thr.xlsx'));
                }),

            ExcelImportAction::make('import')
                ->label('Impor THR')
                ->icon('heroicon-o-cloud-arrow-up')
                ->color('success')
                ->processCollectionUsing(function (string $model, Collection $collection) {
                    foreach ($collection as $row) {
                        if (empty($row['no_induk']) || empty($row['periode_tahun']) || ! isset($row['jumlah_thr'])) {
                            continue;
                        }

                        ThrTahunan::updateOrCreate(
                            [
                                'no_induk'      => $row['no_induk'],
                                'periode_tahun' => $row['periode_tahun'],
                            ],
                            [
                                'jumlah_thr' => $row['jumlah_thr'],
                            ]
                        );
                    }
                }),
            Actions\CreateAction::make(),
        ];
    }
}
