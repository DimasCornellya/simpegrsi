<?php
namespace App\Filament\Widgets;

use App\Models\StatusPegawai;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget;

class StatusPegawaiChart extends ChartWidget {
    use HasWidgetShield;

    protected static ?string $heading = 'Distribusi Pegawai Berdasarkan Status';

    protected static ?int $sort = 2;

    protected function getData(): array {
        $data = StatusPegawai::withCount('pegawai')->get();

        return [
            'datasets' => [
                [
                    'label'           => 'Jumlah Pegawai',
                    'data'            => $data->pluck('pegawai_count')->toArray(),
                    'backgroundColor' => [
                        '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FF6384', 
                    ],
                    'borderWidth'     => 1,
                ],
            ],
            'labels'   => $data->pluck('nama_status_pegawai')->toArray(),
        ];
    }

    protected function getType(): string {
        return 'doughnut';
    }
}