<?php

namespace App\Filament\Resources\PenilaianKinerjaResource\Pages;

use App\Filament\Resources\PenilaianKinerjaResource;
use App\Models\ItemSasaranKinerja;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPenilaianKinerja extends EditRecord
{
    protected static string $resource = PenilaianKinerjaResource::class;

    public array $detailsData = [];
    public array $sumberData = [];

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterFill(): void
    {
        // 1. Ambil semua data yang sudah diisi ke dalam form
        $data = $this->form->getState();

        // 2. Ekstrak data yang dibutuhkan untuk kalkulasi
        $selectedItems = $data['selected_items'] ?? [];
        $selectedItemIds = is_array($selectedItems) ? array_keys(array_filter($selectedItems)) : [];
        $details = $data['details'] ?? [];

        if (empty($selectedItemIds)) {
            return;
        }

        $items = ItemSasaranKinerja::with('master')->whereIn('id', $selectedItemIds)->get();
        
        // 3. Replikasi logika kalkulasi dari Resource
        $capaianPerCategory = [];

        foreach ($details as $itemId => $capaian) {
            $item = $items->firstWhere('id', $itemId);
            if ($item && is_numeric($capaian)) {
                $capaianValue = (int) $capaian;
                $category = $item->master;
                
                $skorAkhirItem = ($category->bobot / 100) * $capaianValue;
                data_set($data, "skor_akhir_item_{$itemId}", number_format($skorAkhirItem, 2));
                
                $capaianPerCategory[$category->id][] = $capaianValue;
            }
        }

        $grandTotalScore = 0;

        foreach ($items->groupBy('master.id') as $categoryId => $categoryItems) {
            $category = $categoryItems->first()->master;
            $capaianValues = $capaianPerCategory[$categoryId] ?? [];
            
            if (count($capaianValues) > 0) {
                $rataRata = array_sum($capaianValues) / count($capaianValues);
                data_set($data, "rata_capaian_cat_{$categoryId}", number_format($rataRata, 2));
                
                $jumlahNilai = ($rataRata / 100) * $category->bobot;
                data_set($data, "jumlah_bobot_cat_{$categoryId}", number_format($jumlahNilai, 2));

                $grandTotalScore += $jumlahNilai;
            } else {
                data_set($data, "rata_capaian_cat_{$categoryId}", 0);
                data_set($data, "jumlah_bobot_cat_{$categoryId}", 0);
            }
        }

        data_set($data, 'total_skor_akhir', number_format($grandTotalScore, 2));

        // 4. Isi kembali form dengan data yang sudah diperbarui (termasuk hasil kalkulasi)
        $this->form->fill($data);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (isset($data['periode'])) {
            $periodeParts = explode('-', $data['periode']);
            $data['tahun_penilaian'] = $periodeParts[0] ?? null;
            $data['bulan_penilaian'] = $periodeParts[1] ?? null;
        }
        
        $details = $this->record->details;
        
        // --- PERBAIKAN UTAMA DI SINI ---
        // Mengubah format array agar checkbox terisi dengan benar
        $selectedIds = $details->pluck('item_sasaran_kinerja_id')->toArray();
        $data['selected_items'] = array_fill_keys($selectedIds, true);
        // --- AKHIR PERBAIKAN ---

        $data['details'] = $details->pluck('capaian', 'item_sasaran_kinerja_id')->toArray();
        $data['sumber_data'] = $details->pluck('sumber_data', 'item_sasaran_kinerja_id')->toArray();
        
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['periode'] = $data['tahun_penilaian'] . '-' . $data['bulan_penilaian'];
        unset($data['bulan_penilaian'], $data['tahun_penilaian']);
        
        $this->detailsData = $data['details'] ?? [];
        $this->sumberData = $data['sumber_data'] ?? [];

        $data['total_skor_akhir'] = $this->calculateFinalScore($data);
        
        unset($data['details'], $data['selected_items'], $data['sumber_data']);

        foreach (array_keys($data) as $key) {
            if (str_starts_with($key, 'rata_capaian_cat_') || str_starts_with($key, 'jumlah_bobot_cat_') || str_starts_with($key, 'skor_akhir_item_')) {
                unset($data[$key]);
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->details()->delete();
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
