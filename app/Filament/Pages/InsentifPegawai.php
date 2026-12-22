<?php
namespace App\Filament\Pages;

use App\Models\InsentifBulanan;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InsentifPegawai extends Page implements HasTable {
    use InteractsWithTable;
    use HasPageShield;

    protected static ?string $navigationIcon  = 'heroicon-o-gift';
    protected static string $view             = 'filament.pages.insentif-pegawai';
    protected static ?string $navigationGroup = 'Insentif';
    protected static ?string $navigationLabel = 'Riwayat Insentif Saya';
    protected static ?string $title           = 'Riwayat Insentif Pegawai';

    public function table(Table $table): Table {
        return $table
            ->query(function (): Builder {
                return InsentifBulanan::query()
                    ->where('status', 'Final')
                    ->whereHas('pegawai', function ($query) {
                        $query->where('no_induk', auth()->user()->no_induk)->orderBy('periode', 'desc');
                    });
            })
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->sortable(),
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->formatStateUsing(fn($state) => Carbon::parse($state)->translatedFormat('F Y'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah_insentif_bruto')
                    ->label('Insentif Bruto')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('total_potongan_insentif')
                    ->label('Total Potongan')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('jumlah_insentif_netto')
                    ->label('Insentif Diterima')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->actions([
                Tables\Actions\Action::make('lihatDetail')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->modalHeading('Detail Insentif Pegawai')
                    ->modalContent(fn($record) => view('filament.modals.detail-insentif', ['insentif' => $record]))
                    ->modalSubmitAction(false),

                Tables\Actions\Action::make('cetakSlip')
                    ->label('Cetak Slip Insentif')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn($record) => route('slip-insentif.cetak', $record->id))
                    ->openUrlInNewTab(),
            ]);
    }
}