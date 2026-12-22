<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as Page;
use App\Filament\Widgets\Welcome;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\DokumenKadaluarsa;
use App\Filament\Widgets\Ruangan;
use App\Filament\Widgets\StatusPegawaiChart;
use App\Filament\Widgets\Profesi;
use App\Filament\Widgets\JenjangPendidikan;
use App\Filament\Widgets\Pensiun;
use App\Filament\Widgets\KenaikanBerkala;
use App\Filament\Widgets\PendapatanPegawaiChart;
use App\Filament\Widgets\KinerjaPegawaiChart;
use App\Filament\Widgets\DokumenKepegawaianWidget;
// use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class Dashboard extends Page
{
    // use HasPageShield;
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static string $view = 'filament.pages.dashboard';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard';
    protected static ?int $navigationSort = 1;

    public function getHeaderWidgets(): array
    {
        return [
            Welcome::class,
            StatsOverview::class,
            Ruangan::class,
            JenjangPendidikan::class,
            StatusPegawaiChart::class,
            Profesi::class,
            DokumenKadaluarsa::class,
            KenaikanBerkala::class,
            Pensiun::class,
            PendapatanPegawaiChart::class,
            KinerjaPegawaiChart::class,
            DokumenKepegawaianWidget::class,
        ];
    }
}