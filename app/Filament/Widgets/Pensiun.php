<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class Pensiun extends BaseWidget
{

    use HasWidgetShield;
    protected static ?string $heading = 'Pegawai Pensiun Ditahun Depan';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
            \App\Models\Pegawai::query()
                ->with(['jabatan', 'ruangan'])
                ->whereRaw('TIMESTAMPDIFF(YEAR, tgl_lahir, CURDATE()) >= 57')
                ->whereRaw('TIMESTAMPDIFF(YEAR, tgl_lahir, CURDATE()) < 58')
            )
            ->columns([
            Tables\Columns\TextColumn::make('nama_lengkap')
                ->label('Nama Pegawai')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('jabatan.nama_jabatan')
                ->label('Jabatan')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('ruangan.nama_ruangan')
                ->label('Ruangan')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('sisa_masa_kerja')
                ->label('Sisa Masa Kerja')
                ->getStateUsing(function ($record) {
                $birthDate = \Carbon\Carbon::parse($record->tgl_lahir);
                $retirementDate = $birthDate->copy()->addYears(58);
                $now = now();
                
                if ($retirementDate->isPast()) {
                    return 'Sudah pensiun';
                }
                
                $diff = $now->diff($retirementDate);
                $months = $diff->m + ($diff->y * 12);
                $days = $diff->d;
                
                if ($months > 0 && $days > 0) {
                    return $months . ' bulan ' . $days . ' hari';
                } elseif ($months > 0) {
                    return $months . ' bulan';
                } else {
                    return $days . ' hari';
                }
                })
                ->color(fn ($record) => \Carbon\Carbon::parse($record->tgl_lahir)->addYears(58)->diffInDays(now()) <= 365 ? 'danger' : 'warning'),
            ])
            ->filters([
            Tables\Filters\SelectFilter::make('jabatan')
                ->label('Jabatan')
                ->relationship('jabatan', 'nama_jabatan')
                ->preload(),
            Tables\Filters\SelectFilter::make('ruangan')
                ->label('Ruangan')
                ->relationship('ruangan', 'nama_ruangan')
                ->preload(),
            ]);
    }
}
