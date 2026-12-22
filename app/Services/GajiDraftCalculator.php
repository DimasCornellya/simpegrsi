<?php

namespace App\Services;

use App\Models\DetailGajiPotongan;
use App\Models\GajiBulanan;
use App\Models\Pegawai;
use App\Models\Pph21Bulanan;
use App\Models\PotonganKeterlambatan;
use App\Models\PotonganPegawai;
use App\Models\RiwayatTunjanganGaji;
use App\Models\SlipHonor;
use App\Models\TunjanganPegawai;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Draft and persist monthly payroll rows.
 *
 * Ported from App\Filament\Pages\ProsesGajiBulanan so the same numbers are produced
 * without Filament. Attendance deductions for month N come from month N-1, matching
 * the legacy behaviour.
 */
class GajiDraftCalculator
{
    public function draft(int $bulan, int $tahun): array
    {
        $periodePresensi = Carbon::create($tahun, $bulan, 1)->subMonth();

        return Pegawai::query()
            ->whereHas('statusPegawai', fn ($query) => $query
                ->where('nama_status_pegawai', '!=', 'Pensiun')
                ->where('nama_status_pegawai', '!=', 'Meninggal'))
            ->whereHas('gajiPokok')
            ->orderBy('nama_lengkap')
            ->get()
            ->map(fn (Pegawai $pegawai) => $this->row($pegawai, $bulan, $tahun, $periodePresensi))
            ->all();
    }

    private function row(Pegawai $pegawai, int $bulan, int $tahun, Carbon $periodePresensi): array
    {
        $gajiPokok = (int) ($pegawai->gajiPokok->gaji_pokok ?? 0);

        $tunjangans = TunjanganPegawai::with('tunjangan')->where('no_induk', $pegawai->no_induk)->get();
        $totalTunjangan = (int) $tunjangans->sum('nominal_tunjangan');
        $detailTunjangan = $tunjangans->map(fn ($tunjangan) => [
            'nama' => $tunjangan->tunjangan->nama_tunjangan,
            'jumlah' => (int) $tunjangan->nominal_tunjangan,
        ])->all();

        $totalHonor = (int) SlipHonor::where('no_induk', $pegawai->no_induk)
            ->whereYear('periode', $tahun)
            ->whereMonth('periode', $bulan)
            ->sum('total_honor_netto');

        $detailPotongan = [];
        $potonganTetap = PotonganPegawai::with('potongan')->where('no_induk', $pegawai->no_induk)->get();
        $totalPotongan = (int) $potonganTetap->sum('jumlah');
        foreach ($potonganTetap as $potongan) {
            $detailPotongan[] = ['nama' => $potongan->potongan->nama_potongan, 'jumlah' => (int) $potongan->jumlah];
        }

        $pph21 = (int) Pph21Bulanan::where('no_induk', $pegawai->no_induk)
            ->whereYear('periode', $tahun)
            ->whereMonth('periode', $bulan)
            ->value('jumlah_pph21');
        if ($pph21 > 0) {
            $detailPotongan[] = ['nama' => 'PPh Pasal 21', 'jumlah' => $pph21];
            $totalPotongan += $pph21;
        }

        $keterlambatan = (int) PotonganKeterlambatan::where('no_induk', $pegawai->no_induk)
            ->whereYear('periode', $periodePresensi->year)
            ->whereMonth('periode', $periodePresensi->month)
            ->value('nominal_potongan');
        if ($keterlambatan > 0) {
            $detailPotongan[] = ['nama' => 'Potongan Keterlambatan', 'jumlah' => $keterlambatan];
            $totalPotongan += $keterlambatan;
        }

        $totalPendapatan = $gajiPokok + $totalTunjangan + $totalHonor;

        return [
            'no_induk' => $pegawai->no_induk,
            'nama_pegawai' => $pegawai->nama_lengkap,
            'gaji_pokok' => $gajiPokok,
            'total_tunjangan' => $totalTunjangan,
            'total_honor' => $totalHonor,
            'total_pendapatan' => $totalPendapatan,
            'total_potongan' => $totalPotongan,
            'sisa_gaji' => $totalPendapatan - $totalPotongan,
            'detail_tunjangan' => $detailTunjangan,
            'detail_potongan' => $detailPotongan,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    public function save(array $rows, int $bulan, int $tahun): int
    {
        $periode = Carbon::create($tahun, $bulan, 1)->format('Y-m-d');

        return DB::transaction(function () use ($rows, $periode) {
            foreach ($rows as $row) {
                $gaji = GajiBulanan::updateOrCreate(
                    ['no_induk' => $row['no_induk'], 'periode' => $periode],
                    [
                        'gaji_pokok' => (int) $row['gaji_pokok'],
                        'total_tunjangan' => (int) $row['total_tunjangan'],
                        'total_pendapatan' => (int) $row['total_pendapatan'],
                        'total_potongan' => (int) $row['total_potongan'],
                        'sisa_gaji' => (int) $row['sisa_gaji'],
                    ]
                );

                RiwayatTunjanganGaji::where('id_gaji_bulanan', $gaji->id_gaji_bulanan)->delete();
                foreach ($row['detail_tunjangan'] ?? [] as $tunjangan) {
                    RiwayatTunjanganGaji::create([
                        'id_gaji_bulanan' => $gaji->id_gaji_bulanan,
                        'nama_tunjangan' => $tunjangan['nama'],
                        'jumlah_tunjangan' => (int) $tunjangan['jumlah'],
                    ]);
                }

                DetailGajiPotongan::where('id_gaji_bulanan', $gaji->id_gaji_bulanan)->delete();
                foreach ($row['detail_potongan'] ?? [] as $potongan) {
                    DetailGajiPotongan::create([
                        'id_gaji_bulanan' => $gaji->id_gaji_bulanan,
                        'nama_potongan' => $potongan['nama'],
                        'jumlah_potongan' => (int) $potongan['jumlah'],
                    ]);
                }
            }

            return count($rows);
        });
    }
}
