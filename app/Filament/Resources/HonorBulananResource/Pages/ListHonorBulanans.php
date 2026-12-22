<?php
namespace App\Filament\Resources\HonorBulananResource\Pages;

use App\Filament\Resources\HonorBulananResource;
use App\Models\HonorBulanan;
use App\Models\JenisHonor;
use EightyNine\ExcelImport\ExcelImportAction;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Collection;

class ListHonorBulanans extends ListRecords {
    protected static string $resource = HonorBulananResource::class;

    public ?int $id_jenis_honor = null;

    protected function getHeaderActions(): array {
        return [
            Action::make('downloadContoh')
                ->label('Contoh Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    return response()->download(public_path('templates/template_import_honor.xlsx'));
                }),

            ExcelImportAction::make('import')
                ->label('Impor Honor')
                ->icon('heroicon-o-cloud-arrow-up')
                ->color('success')
                ->beforeUploadField([
                    Select::make('id_jenis_honor')
                        ->label('Pilih Jenis Honor untuk Diimpor')
                        ->options(JenisHonor::query()->pluck('nama_jenis_honor', 'id_jenis_honor'))
                        ->required(),
                ])
                ->beforeImport(function (array $data) {
                    $this->id_jenis_honor = $data['id_jenis_honor'];
                })
                ->processCollectionUsing(function (string $model, Collection $collection) {
                    foreach ($collection as $row) {
                        if (empty($row['no_induk']) || empty($row['periode']) || ! isset($row['jumlah_honor_bruto'])) {
                            continue;
                        }

                        $periodeValue = $row['periode'];
                        if (is_numeric($periodeValue)) {
                            $periode = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($periodeValue)->format('Y-m-d');
                        } else {
                            $periode = \Carbon\Carbon::parse($periodeValue)->format('Y-m-d');
                        }

                        HonorBulanan::firstOrNew([
                            'id_jenis_honor' => $this->id_jenis_honor,
                            'no_induk'       => $row['no_induk'],
                            'periode'        => $periode,
                        ])->fill([
                            'jumlah_honor_bruto' => $row['jumlah_honor_bruto'],
                            'status'             => 'Draft',
                        ])->save();
                    }
                }),

            Actions\CreateAction::make(),
        ];
    }
}