<?php
namespace App\Filament\Widgets;

use App\Models\GajiBulanan;
use App\Models\InsentifBulanan;
use App\Models\SlipHonor;
use Filament\Widgets\ChartWidget;

class PendapatanPegawaiChart extends ChartWidget {
    protected static ?string $heading = 'Pendapatan 12 Bulan Terakhir';

    protected static ?string $pollingInterval = '30s';

    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array {
        $noInduk = auth()->user()->no_induk;
        
        if (!$noInduk) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $gajiData     = [];
        $insentifData = [];
        $honorData    = [];
        $labels       = [];

        // Loop untuk 12 bulan terakhir (dari 11 bulan lalu hingga bulan ini)
        for ($i = 11; $i >= 0; $i--) {
            $month       = now()->subMonths($i);
            $year        = $month->year;
            $monthNumber = $month->month;

            // 1. Ambil Gaji Bersih per pegawai
            $gajiData[] = GajiBulanan::where('no_induk', $noInduk)
                ->whereYear('periode', $year)
                ->whereMonth('periode', $monthNumber)
                ->sum('sisa_gaji');

            // 2. Ambil Insentif Netto per pegawai yang sudah Final
            $insentifData[] = InsentifBulanan::where('no_induk', $noInduk)
                ->where('status', 'Final')
                ->whereYear('periode', $year)
                ->whereMonth('periode', $monthNumber)
                ->sum('jumlah_insentif_netto');

            // 3. Ambil Honor Netto per pegawai
            $honorData[] = SlipHonor::where('no_induk', $noInduk)
                ->whereYear('periode', $year)
                ->whereMonth('periode', $monthNumber)
                ->sum('total_honor_netto');

            // Buat label untuk sumbu X (contoh: Agu 2025)
            $labels[] = $month->translatedFormat('M Y');
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Take Home Pay Gaji',
                    'data'            => $gajiData,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.5)', // Biru
                    'borderColor'     => 'rgb(54, 162, 235)',
                ],
                [
                    'label'           => 'Take Home Pay Insentif',
                    'data'            => $insentifData,
                    'backgroundColor' => 'rgba(75, 192, 192, 0.5)', // Hijau
                    'borderColor'     => 'rgb(75, 192, 192)',
                ],
                [
                    'label'           => 'Take Home Pay Honor',
                    'data'            => $honorData,
                    'backgroundColor' => 'rgba(255, 159, 64, 0.5)', // Oranye
                    'borderColor'     => 'rgb(255, 159, 64)',
                ],
            ],
            'labels'   => $labels,
        ];
    }

    protected function getType(): string {
        return 'line';
    }
}
