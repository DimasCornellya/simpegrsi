<?php
namespace App\Filament\Resources\PemetaanPenilaiResource\Pages;

use App\Filament\Resources\PemetaanPenilaiResource;
use App\Models\Pegawai;
use App\Models\PemetaanPenilai;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListPemetaanPenilais extends ListRecords {
    protected static string $resource = PemetaanPenilaiResource::class;

    protected function getHeaderActions(): array {
        return [
            // Gantikan Actions\CreateAction::make() dengan ini
            Actions\Action::make('create')
                ->label('Buat Pemetaan Baru')
                ->icon('heroicon-o-plus')
                ->form([
                    Select::make('penilai_no_induk')
                        ->label('Pilih Penilai')
                        ->options(Pegawai::pluck('nama_lengkap', 'no_induk'))
                        ->searchable()
                        ->required(),
                    Select::make('pegawai_yang_dinilai')
                        ->label('Pilih Pegawai yang Dinilai')
                        ->options(Pegawai::pluck('nama_lengkap', 'no_induk'))
                        ->multiple()
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $penilaiNoInduk = $data['penilai_no_induk'];

                    foreach ($data['pegawai_yang_dinilai'] as $pegawaiNoInduk) {
                        PemetaanPenilai::create([
                            'penilai_no_induk' => $penilaiNoInduk,
                            'pegawai_no_induk' => $pegawaiNoInduk,
                        ]);
                    }

                    Notification::make()
                        ->title('Pemetaan penilai berhasil dibuat')
                        ->success()
                        ->send();
                }),
        ];
    }
}