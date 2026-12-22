<?php
namespace App\Filament\Widgets;

use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Illuminate\Database\Eloquent\Builder;

class Ruangan extends BaseWidget {
    use HasWidgetShield;
    
    protected static ?string $heading = 'Jumlah Pegawai per Ruangan';

    public function getColumns(): int | string | array {
        return [
            'lg' => 4,
            'md' => 4,
            'sm' => 12,
            'xs' => 12,
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                \App\Models\Ruangan::query()->withCount('pegawai')
            )
            ->columns([
                TextColumn::make('nama_ruangan')
                    ->label('Nama Ruangan')
                    ->sortable(),
                TextColumn::make('pegawai_count')
                    ->label('Jumlah Pegawai')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('pegawai_count', 'desc')
            ->defaultPaginationPageOption(10);
    }
}
