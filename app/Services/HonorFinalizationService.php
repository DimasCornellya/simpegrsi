<?php

namespace App\Services;

use App\Models\DetailSlipHonor;
use App\Models\HonorBulanan;
use App\Models\PotonganHonorPegawai;
use App\Models\RiwayatPotonganHonor;
use App\Models\SlipHonor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Draft and finalize monthly honor slips.
 *
 * Ported from App\Filament\Pages\ProsesFinalisasiHonor. Only Draft honor rows are
 * grouped per employee; each finalized slip is written once and the source rows
 * are marked Final in the same transaction.
 */
class HonorFinalizationService
{
    public function draft(int $bulan, int $tahun): array
    {
        $grouped = HonorBulanan::whereYear('periode', $tahun)
            ->whereMonth('periode', $bulan)
            ->where('status', 'Draft')
            ->with('pegawai', 'jenisHonor')
            ->get()
            ->groupBy('no_induk');

        $rows = [];
        foreach ($grouped as $noInduk => $honors) {
            $bruto = (int) $honors->sum('jumlah_honor_bruto');

            $potonganPegawai = PotonganHonorPegawai::with('jenisPotonganHonor')->where('no_induk', $noInduk)->get();
            $totalPotongan = (int) $potonganPegawai->sum('jumlah_potongan_honor');

            $rows[] = [
                'no_induk' => $noInduk,
                'nama_pegawai' => $honors->first()->pegawai->nama_lengkap,
                'bruto' => $bruto,
                'total_potongan' => $totalPotongan,
                'netto' => $bruto - $totalPotongan,
                'detail_potongan' => $potonganPegawai->map(fn ($potongan) => [
                    'nama' => $potongan->jenisPotonganHonor->nama_jenis_potongan_honor,
                    'jumlah' => (int) $potongan->jumlah_potongan_honor,
                ])->all(),
                'detail_honor_diterima' => $honors->map(fn ($honor) => [
                    'nama_jenis_honor' => $honor->jenisHonor->nama_jenis_honor,
                    'jumlah_bruto' => (int) $honor->jumlah_honor_bruto,
                ])->all(),
            ];
        }

        usort($rows, fn ($a, $b) => strcmp($a['nama_pegawai'], $b['nama_pegawai']));

        return $rows;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    public function finalize(array $rows, int $bulan, int $tahun): int
    {
        $periode = Carbon::create($tahun, $bulan, 1)->format('Y-m-d');

        return DB::transaction(function () use ($rows, $bulan, $tahun, $periode) {
            foreach ($rows as $row) {
                $slip = SlipHonor::create([
                    'no_induk' => $row['no_induk'],
                    'periode' => $periode,
                    'total_honor_bruto' => (int) $row['bruto'],
                    'total_potongan_honor' => (int) $row['total_potongan'],
                    'total_honor_netto' => (int) $row['netto'],
                ]);

                foreach ($row['detail_honor_diterima'] as $detail) {
                    DetailSlipHonor::create([
                        'id_slip_honor' => $slip->id_slip_honor,
                        'nama_jenis_honor' => $detail['nama_jenis_honor'],
                        'jumlah_bruto' => (int) $detail['jumlah_bruto'],
                    ]);
                }

                foreach ($row['detail_potongan'] as $potongan) {
                    RiwayatPotonganHonor::create([
                        'id_slip_honor' => $slip->id_slip_honor,
                        'nama_potongan' => $potongan['nama'],
                        'jumlah_potongan' => (int) $potongan['jumlah'],
                    ]);
                }

                HonorBulanan::where('no_induk', $row['no_induk'])
                    ->whereYear('periode', $tahun)
                    ->whereMonth('periode', $bulan)
                    ->where('status', 'Draft')
                    ->update(['status' => 'Final']);
            }

            return count($rows);
        });
    }
}
