<?php

namespace App\Services;

use App\Models\PenilaianKinerja;

/**
 * Builds the grouped detail view shared by the employee appraisal history and
 * the verifier screen. Score per category follows the PDF template:
 * (rata-rata capaian / 100) * bobot.
 */
class PenilaianKinerjaReport
{
    public function build(PenilaianKinerja $penilaian): array
    {
        $details = $penilaian->details()->with('item.master')->get();

        return $details->groupBy(fn ($detail) => $detail->item?->master?->nama_kinerja ?? 'Tanpa Kategori')
            ->map(function ($group, $categoryName) {
                $master = $group->first()->item->master;
                $bobot = (float) ($master->bobot ?? 0);
                $totalCapaian = $group->sum(fn ($detail) => (float) $detail->capaian);
                $rataRata = $group->count() > 0 ? $totalCapaian / $group->count() : 0;

                return [
                    'kategori' => $categoryName,
                    'bobot' => $bobot,
                    'items' => $group->map(fn ($detail) => [
                        'nama_item' => $detail->item->nama_item,
                        'sumber_data' => $detail->sumber_data,
                        'capaian' => (float) $detail->capaian,
                        'skor_akhir' => (float) $detail->skor_akhir,
                    ])->values()->all(),
                    'rata_rata' => round($rataRata, 2),
                    'jumlah_nilai' => round(($rataRata / 100) * $bobot, 2),
                ];
            })
            ->values()
            ->all();
    }
}
