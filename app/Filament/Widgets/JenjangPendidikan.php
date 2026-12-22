<?php
namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class JenjangPendidikan extends ChartWidget {
    use HasWidgetShield;
    protected static ?string $heading = 'Jumlah Pegawai per Jenjang Pendidikan';

    public function getColumns(): int | string | array
    {
        return [
            'lg' => 4,
            'md' => 4,
            'sm' => 12,
            'xs' => 12,
        ];
    }

    protected function getData(): array {
        return [
            'datasets' => [
                [
                    'label'           => 'Jumlah Pegawai',
                    'data'            => \App\Models\JenjangPendidikan::withCount('pegawai')
                        ->get()
                        ->pluck('pegawai_count')
                        ->toArray(),
                    'backgroundColor' => [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                        '#FF9F40',
                        '#FF6B6B',
                        '#4ECDC4',
                        '#45B7D1',
                        '#96CEB4',
                        '#FFEAA7',
                        '#DDA0DD',
                        '#98D8C8',
                        '#F7DC6F',
                        '#BB8FCE',
                        '#85C1E9',
                        '#F8C471',
                        '#82E0AA',
                        '#F1948A',
                        '#AED6F1',
                        '#A9DFBF',
                        '#F9E79F',
                        '#D7BDE2',
                        '#A3E4D7',
                        '#FAD7A0',
                    ],
                    'borderWidth'     => 1,
                ],
            ],
            'labels'   => \App\Models\JenjangPendidikan::all()
                ->pluck('nama_jenjang_pendidikan')
                ->toArray(),
        ];
    }

    protected function getType(): string {
        return 'doughnut';
    }
}
