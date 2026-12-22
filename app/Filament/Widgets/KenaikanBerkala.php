<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class KenaikanBerkala extends BaseWidget
{

    use HasWidgetShield;
    protected static ?string $heading = 'Pegawai Kenaikan Berkala Dalam < 18 Bulan';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
            \App\Models\Pegawai::query()
                ->whereNotNull('tgl_kenaikan')
                ->where('tgl_kenaikan', '>', now()->subMonths(18))
            )
            ->columns([
            Tables\Columns\TextColumn::make('no_induk')
                ->label('No Induk')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('nama_lengkap')
                ->label('Nama Lengkap')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('jabatan.nama_jabatan')
                ->label('Jabatan')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('tgl_kenaikan')
                ->label('Tanggal Kenaikan Berkala')
                ->date('d F Y')
                ->sortable(),
            Tables\Columns\TextColumn::make('sisa_waktu')
                ->label('Sisa Waktu')
                ->getStateUsing(function ($record) {
                    if (empty($record->tgl_kenaikan)) {
                        return null;
                    }
                    
                    $now = now();
                    $tglKenaikan = \Carbon\Carbon::parse($record->tgl_kenaikan);
                    
                    if ($now->lt($tglKenaikan)) {
                        $diff = $now->diff($tglKenaikan);
                        $months = $diff->m + ($diff->y * 12);
                        $days = $diff->d;
                        
                        if ($months > 0 && $days > 0) {
                            return $months . ' bulan ' . $days . ' hari';
                        } elseif ($months > 0) {
                            return $months . ' bulan';
                        } else {
                            return $days . ' hari';
                        }
                    }
                    
                    return 'Sudah lewat';
                })
                ->color(fn ($record) => now()->lt(\Carbon\Carbon::parse($record->tgl_kenaikan)) ? 'success' : 'danger')
                ->placeholder('-'),
            ])
            ->filters([
                
            ]);
    }
}
