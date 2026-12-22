<?php

namespace App\Services;

use App\Models\InsentifBulanan;
use App\Models\PotonganInsentifPegawai;
use App\Models\RiwayatPotonganInsentif;
use Illuminate\Support\Facades\DB;

/**
 * Draft and finalize monthly incentive rows.
 *
 * Ported from App\Filament\Pages\ProsesFinalisasiInsentif. Incentives have no
 * separate slip table: each Draft row is updated in place and marked Final.
 */
class InsentifFinalizationService
{
    public function draft(int $bulan, int $tahun): array
    {
        return InsentifBulanan::with('pegawai')
            ->whereYear('periode', $tahun)
            ->whereMonth('periode', $bulan)
            ->where('status', 'Draft')
            ->join('pegawai', 'insentif_bulanan.no_induk', '=', 'pegawai.no_induk')
            ->orderBy('pegawai.nama_lengkap')
            ->select('insentif_bulanan.*')
            ->get()
            ->map(function (InsentifBulanan $insentif) {
                $potonganTetap = PotonganInsentifPegawai::with('potonganInsentif')
                    ->where('no_induk', $insentif->no_induk)
                    ->get();

                $detailPotongan = $potonganTetap->map(fn ($potongan) => [
                    'nama' => $potongan->potonganInsentif->nama_potongan_insentif,
                    'jumlah' => (int) $potongan->jumlah_potongan_insentif,
                ])->all();
                $totalPotongan = (int) $potonganTetap->sum('jumlah_potongan_insentif');

                $pph21 = (int) ($insentif->potongan_pph21 ?? 0);
                if ($pph21 > 0) {
                    $detailPotongan[] = ['nama' => 'PPh Pasal 21', 'jumlah' => $pph21];
                    $totalPotongan += $pph21;
                }

                $bruto = (int) $insentif->jumlah_insentif_bruto;

                return [
                    'id' => $insentif->id,
                    'no_induk' => $insentif->no_induk,
                    'nama_pegawai' => $insentif->pegawai->nama_lengkap,
                    'bruto' => $bruto,
                    'total_potongan' => $totalPotongan,
                    'netto' => $bruto - $totalPotongan,
                    'detail_potongan' => $detailPotongan,
                ];
            })
            ->all();
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    public function finalize(array $rows): int
    {
        return DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $insentif = InsentifBulanan::findOrFail($row['id']);
                $insentif->update([
                    'jumlah_insentif_bruto' => (int) $row['bruto'],
                    'total_potongan_insentif' => (int) $row['total_potongan'],
                    'jumlah_insentif_netto' => (int) $row['netto'],
                    'status' => 'Final',
                ]);

                RiwayatPotonganInsentif::where('insentif_bulanan_id', $insentif->id)->delete();
                foreach ($row['detail_potongan'] as $potongan) {
                    RiwayatPotonganInsentif::create([
                        'insentif_bulanan_id' => $insentif->id,
                        'nama_potongan' => $potongan['nama'],
                        'jumlah_potongan' => (int) $potongan['jumlah'],
                    ]);
                }
            }

            return count($rows);
        });
    }
}
