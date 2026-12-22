<?php
namespace App\Filament\Widgets;

use App\Models\DokumenKepegawaian;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class DokumenKepegawaianWidget extends BaseWidget {
    use HasWidgetShield;
    /**
     * @var int | string | array<string, int | string | null>
     */
    protected int | string | array $columnSpan = 'full';

    /**
     * Judul yang akan ditampilkan di atas widget.
     * @var string|null
     */
    protected static ?string $heading = 'Download Dokumen Kepegawaian';

    public function table(Table $table): Table {
        return $table
            ->query(DokumenKepegawaian::query())
            ->defaultSort('nama_dokumen', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('nama_dokumen')
                    ->label('Nama Dokumen'),
            ])
            ->actions([
                Tables\Actions\Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function ($record) {
                        $filePath = storage_path('app/public/' . $record->file_path);
                        if (! file_exists($filePath)) {
                            $this->notify('danger', 'File tidak ditemukan.');
                            return;
                        }

                        return response()->download($filePath, $record->nama_dokumen . '.pdf');
                    }),
            ]);
    }
}