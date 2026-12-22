<?php
namespace App\Filament\Widgets;

use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class Profesi extends BaseWidget {
    use HasWidgetShield;

    protected static ?string $heading = 'Jumlah Pegawai per Profesi';

    public function getColumns(): int | string | array {
        return [
            'lg' => 4,
            'md' => 4,
            'sm' => 12,
            'xs' => 12,
        ];
    }

    public function table(Table $table): Table {
        return $table
            ->query(
                \App\Models\Profesi::query()->withCount('pegawai')
            )
            ->columns([
                TextColumn::make('nama_profesi')
                    ->label('Nama Profesi')
                    ->searchable()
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