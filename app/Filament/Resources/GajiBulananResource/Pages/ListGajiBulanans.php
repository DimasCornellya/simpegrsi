<?php
namespace App\Filament\Resources\GajiBulananResource\Pages;

use App\Filament\Resources\GajiBulananResource;
use App\Http\Controllers\GajiBulananController;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\App;

class ListGajiBulanans extends ListRecords {
    protected static string $resource = GajiBulananResource::class;

    protected function getHeaderActions(): array {
        return [
            // Actions\Action::make('buatGaji')
            //     ->label('Buat Gaji')
            //     ->icon('heroicon-o-banknotes')
            //     ->form([
            //         Forms\Components\Select::make('bulan')
            //             ->label('Pilih Bulan')
            //             ->options([
            //                 '1' => 'Januari', '2'    => 'Februari', '3' => 'Maret', '4'     => 'April',
            //                 '5' => 'Mei', '6'        => 'Juni', '7'     => 'Juli', '8'      => 'Agustus',
            //                 '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
            //             ])
            //             ->required(),
            //         Forms\Components\TextInput::make('tahun')
            //             ->label('Pilih Tahun')
            //             ->numeric()
            //             ->default(date('Y'))
            //             ->required(),
            //     ])
            //     ->action(function (array $data) {
            //         $controller = app(GajiBulananController::class);
            //         $result     = $controller->generateWithPeriod($data['bulan'], $data['tahun']);

            //         if ($result) {
            //             \Filament\Notifications\Notification::make()
            //                 ->title('Gaji berhasil digenerate!')
            //                 ->success()
            //                 ->send();
            //         } else {
            //             \Filament\Notifications\Notification::make()
            //                 ->title('Gagal generate gaji. Cek log untuk detail.')
            //                 ->danger()
            //                 ->send();
            //         }
            //     })
            //     ->requiresConfirmation()
            //     ->modalHeading('Buat Gaji')
            //     ->modalDescription('Pilih bulan dan tahun untuk membuat gaji bulanan.')
            //     ->modalIcon('heroicon-o-banknotes')
            //     ->modalSubmitActionLabel('Buat Gaji'),
        ];
    }
}
