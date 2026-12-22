<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class DokumenKadaluarsa extends BaseWidget
{

    use HasWidgetShield;
    protected static ?string $heading = 'Dokumen Kadaluarsa Dalam < 3 Bulan';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
            \App\Models\Berkas::query()
                ->with('pegawai')
                ->whereNotNull('expired_at')
                ->where('expired_at', '<=', now()->addMonths(3))
                ->where('expired_at', '>=', now())
            )
            ->columns([
            Tables\Columns\TextColumn::make('pegawai.no_induk')
                ->label('No Induk')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                ->label('Nama Lengkap')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('pegawai.jabatan.nama_jabatan')
                ->label('Jabatan')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('nama_berkas')
                ->label('Nama Berkas')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('expired_at')
                ->label('Tanggal Kadaluarsa')
                ->date('d F Y')
                ->sortable(),
            Tables\Columns\TextColumn::make('sisa_waktu')
                ->label('Sisa Waktu')
                ->getStateUsing(function ($record) {
                    $now = now();
                    $expired = \Carbon\Carbon::parse($record->expired_at);
                    $months = floor($now->diffInMonths($expired));
                    $days = $now->diffInDays($expired) % 30;
                    
                    if ($months > 0 && $days > 0) {
                        return $months . ' bulan ' . $days . ' hari';
                    } elseif ($months > 0) {
                        return $months . ' bulan';
                    } else {
                        return $days . ' hari';
                    }
                })
                ->color(fn ($record) => \Carbon\Carbon::parse($record->expired_at)->diffInDays(now()) <= 30 ? 'danger' : 'warning')
                ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('nama_berkas')
                    ->label('Berkas')
                    ->options(function () {
                        return \App\Models\Berkas::whereNotNull('expired_at')
                            ->where('expired_at', '<=', now()->addMonths(3))
                            ->where('expired_at', '>=', now())
                            ->distinct()
                            ->pluck('nama_berkas', 'nama_berkas');
                    }),
                Tables\Filters\SelectFilter::make('jabatan')
                    ->label('Jabatan')
                    ->relationship('pegawai.jabatan', 'nama_jabatan')
                    ->preload(),
            ]);
    }
}
