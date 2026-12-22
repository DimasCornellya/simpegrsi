<?php

namespace App\Filament\Widgets;

use App\Models\PenilaianKinerja;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class KinerjaPegawaiChart extends ChartWidget
{
    protected static ?string $heading = 'Penilaian Kinerja 12 Bulan Terakhir';

    protected static ?string $pollingInterval = null;

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $noInduk = auth()->user()->no_induk;
        
        if (!$noInduk) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $scoresData = [];
        $labels = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $score = PenilaianKinerja::where('pegawai_no_induk', $noInduk)
                ->where('status', 'Selesai')
                ->where('periode', $month->format('Y-m'))
                ->avg('total_skor_akhir');

            $scoresData[] = $score ?? 0;
            
            $labels[] = $month->translatedFormat('M Y');
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Nilai Akhir Kinerja',
                    'data'            => $scoresData,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.5)',
                    'borderColor'     => 'rgb(54, 162, 235)',
                    'tension'         => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
