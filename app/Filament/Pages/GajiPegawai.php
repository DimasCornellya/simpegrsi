<?php
namespace App\Filament\Pages;

use App\Models\GajiBulanan;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class GajiPegawai extends Page implements HasTable
{
    use InteractsWithTable;
    use HasPageShield;
    
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.pages.gaji-pegawai';
    protected static ?string $navigationGroup = 'Gaji';
    protected static ?string $navigationLabel = 'Riwayat Gaji Saya';
    protected static ?string $title = 'Riwayat Gaji Pegawai';
    
    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                return GajiBulanan::query()->whereHas('pegawai', function ($query) {
                    $query->where('no_induk', auth()->user()->no_induk);
                })->orderBy('periode', 'desc');
            })
            ->columns([
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->formatStateUsing(fn($state) => Carbon::parse($state)->translatedFormat('F Y'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->sortable(),
                Tables\Columns\TextColumn::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('total_potongan')
                    ->label('Total Potongan')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('sisa_gaji')
                    ->label('Gaji Bersih')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->actions([
                Tables\Actions\Action::make('lihatDetail')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->modalHeading('Detail Gaji Pegawai')
                    ->modalContent(fn($record) => view('filament.modals.detail-gaji', ['gaji' => $record]))
                    ->modalSubmitAction(false),

                Tables\Actions\Action::make('cetakSlip')
                    ->label('Cetak Slip Gaji')
                    ->icon('heroicon-o-printer')
                    ->url(fn($record) => route('slip-gaji.cetak', $record->id_gaji_bulanan))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->action(fn($records) => $records->each->forceDelete()),
                ]),
            ]);
    }
}