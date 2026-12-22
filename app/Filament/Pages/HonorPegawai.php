<?php
// app/Filament/Pages/HonorPegawai.php

namespace App\Filament\Pages;

use App\Models\SlipHonor;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HonorPegawai extends Page implements HasTable
{
    use InteractsWithTable;
    use HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static string $view = 'filament.pages.honor-pegawai';
    protected static ?string $navigationGroup = 'Honor';
    protected static ?string $navigationLabel = 'Riwayat Honor Saya';
    protected static ?string $title = 'Riwayat Honor Pegawai';

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                return SlipHonor::query()
                    ->whereHas('pegawai', function ($query) {
                        $query->where('no_induk', auth()->user()->no_induk)->orderBy('periode', 'desc');
                    });
            })
            ->columns([
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->formatStateUsing(fn($state) => Carbon::parse($state)->translatedFormat('F Y'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_honor_bruto')
                    ->label('Total Honor Bruto')
                    ->numeric(0, ',', '.'),
                Tables\Columns\TextColumn::make('total_potongan_honor')
                    ->label('Total Potongan')
                    ->numeric(0, ',', '.'),
                Tables\Columns\TextColumn::make('total_honor_netto')
                    ->label('Honor Diterima')
                    ->numeric(0, ',', '.'),
            ])
            ->actions([
                Tables\Actions\Action::make('lihatDetail')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->modalHeading('Detail Honor Pegawai')
                    ->modalContent(fn($record) => view('filament.modals.detail-honor', ['honor' => $record]))
                    ->modalSubmitAction(false),

                Tables\Actions\Action::make('cetakSlip')
                    ->label('Cetak Slip Honor')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn($record) => route('slip-honor.cetak', $record->id_slip_honor))
                    ->openUrlInNewTab(),
            ]);
    }
}