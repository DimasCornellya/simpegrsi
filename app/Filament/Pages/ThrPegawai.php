<?php
// app/Filament/Pages/ThrPegawai.php

namespace App\Filament\Pages;

use App\Models\ThrTahunan;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class ThrPegawai extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static string $view = 'filament.pages.thr-pegawai';
    protected static ?string $navigationGroup = 'Gaji';
    protected static ?string $navigationLabel = 'Riwayat THR Saya';
    protected static ?string $title = 'Riwayat THR';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => ThrTahunan::query()->where('no_induk', auth()->user()->no_induk))
            ->columns([
                TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->sortable(),
                TextColumn::make('periode_tahun')
                    ->label('Tahun'),
                TextColumn::make('jumlah_thr')
                    ->label('Jumlah Diterima')
                    ->numeric(0, ',', '.'),
            ])
            ->defaultSort('periode_tahun', 'desc')
            ->actions([
                Action::make('lihatDetail')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->modalContent(fn($record) => view('filament.modals.detail-thr', ['thr' => $record]))
                    ->modalSubmitAction(false),
                Action::make('cetakSlip')
                    ->label('Cetak Slip THR')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn($record) => route('slip-thr.cetak', $record->id))
                    ->openUrlInNewTab(),
            ]);
    }
}