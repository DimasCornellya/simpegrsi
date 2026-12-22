<?php

namespace App\Filament\Resources\PenilaianKinerjaResource\Pages;

use App\Filament\Resources\PenilaianKinerjaResource;
use App\Models\ItemSasaranKinerja;
use Filament\Resources\Pages\CreateRecord;

class CreatePenilaianKinerja extends CreateRecord
{
    protected static string $resource = PenilaianKinerjaResource::class;
    protected static bool $canCreateAnother = false;
    
    public array $detailsData = [];
    public array $sumberData = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['penilai_no_induk'] = auth()->user()->no_induk;
        $data['periode'] = $data['tahun_penilaian'] . '-' . $data['bulan_penilaian'];
        unset($data['bulan_penilaian'], $data['tahun_penilaian']);

        $this->detailsData = $data['details'] ?? [];
        $this->sumberData = $data['sumber_data'] ?? [];
        
        // --- PERBAIKAN: Hitung total skor akhir sebelum menyimpan ---
        $data['total_skor_akhir'] = $this->calculateFinalScore($data);

        unset($data['details'], $data['selected_items'], $data['sumber_data']);
        
        foreach (array_keys($data) as $key) {
            if (str_starts_with($key, 'rata_capaian_cat_') || str_starts_with($key, 'jumlah_bobot_cat_') || str_starts_with($key, 'skor_akhir_item_')) {
                unset($data[$key]);
            }
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $items = ItemSasaranKinerja::with('master')->whereIn('id', array_keys($this->detailsData))->get()->keyBy('id');
        foreach ($this->detailsData as $itemId => $capaian) {
            $item = $items->get($itemId);
            if ($item && is_numeric($capaian)) {
                $bobot = $item->master->bobot;
                $skorAkhir = ($bobot / 100) * (int)$capaian;
                $this->record->details()->create([
                    'item_sasaran_kinerja_id' => $itemId,
                    'sumber_data' => $this->sumberData[$itemId] ?? null,
                    'capaian' => $capaian,
                    'skor_akhir' => $skorAkhir,
                ]);
            }
        }
    }

    private function calculateFinalScore(array $data): float
    {
        $details = $data['details'] ?? [];
        $selectedItems = $data['selected_items'] ?? [];
        $selectedItemIds = is_array($selectedItems) ? array_keys(array_filter($selectedItems)) : [];

        if (empty($selectedItemIds) || empty($details)) {
            return 0;
        }
        
        $items = ItemSasaranKinerja::with('master')->whereIn('id', $selectedItemIds)->get();
        $capaianPerCategory = [];

        foreach ($details as $itemId => $capaian) {
            $item = $items->firstWhere('id', $itemId);
            if ($item && is_numeric($capaian)) {
                $capaianPerCategory[$item->master->id][] = (int)$capaian;
            }
        }

        $grandTotalScore = 0;
        foreach ($items->groupBy('master.id') as $categoryId => $categoryItems) {
            $category = $categoryItems->first()->master;
            $capaianValues = $capaianPerCategory[$categoryId] ?? [];
            if (count($capaianValues) > 0) {
                $rataRata = array_sum($capaianValues) / count($capaianValues);
                $jumlahNilai = ($rataRata / 100) * $category->bobot;
                $grandTotalScore += $jumlahNilai;
            }
        }
        
        return $grandTotalScore;
    }
}
