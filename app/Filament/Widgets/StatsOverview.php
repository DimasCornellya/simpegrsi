<?php
namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class StatsOverview extends BaseWidget {
    use HasWidgetShield;
    protected function getStats(): array {
        return [
            Stat::make('Jumlah Pegawai', \App\Models\Pegawai::count())
                ->description('Total pegawai')
                ->descriptionIcon('heroicon-m-users'),
            Stat::make('Jumlah Pegawai Laki-laki', \App\Models\Pegawai::where('jk', 'L')->count())
                ->description('Total pegawai laki-laki')
                ->descriptionIcon('heroicon-m-user'),
            Stat::make('Jumlah Pegawai Perempuan', \App\Models\Pegawai::where('jk', 'P')->count())
                ->description('Total pegawai perempuan')
                ->descriptionIcon('heroicon-m-user'),
        ];
    }
}
