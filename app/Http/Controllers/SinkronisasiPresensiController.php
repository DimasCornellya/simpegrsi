<?php

namespace App\Http\Controllers;

use App\Models\PotonganKeterlambatan;
use App\Services\PresensiService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SinkronisasiPresensiController extends Controller
{
    public function index(Request $request, PresensiService $presensiService): Response|RedirectResponse
    {
        abort_unless($request->user()->can('page_SinkronisasiPresensi'), 403);

        $bulan = (int) $request->query('bulan');
        $tahun = (int) $request->query('tahun');
        $valid = $bulan >= 1 && $bulan <= 12 && $tahun >= 1900 && $tahun <= 2100;

        $rows = [];
        $fetched = false;
        $error = null;

        if ($valid) {
            $start = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $response = $presensiService->getResumeRekapitulasi($start, $end);

            if ($response->successful()) {
                $fetched = true;
                $rows = collect($response->json('data') ?? [])
                    ->where('nominal_potongan', '>', 0)
                    ->map(fn ($item) => [
                        'no_induk' => $item['no_induk'] ?? null,
                        'full_name' => $item['full_name'] ?? null,
                        'nominal_potongan' => (int) round($item['nominal_potongan']),
                    ])
                    ->filter(fn ($item) => $item['no_induk'] !== null)
                    ->values()
                    ->all();
            } else {
                $error = "Status: {$response->status()}. Pesan: " . ($response->json('message') ?? 'Tidak ada pesan error.');
            }
        }

        return Inertia::render('SinkronisasiPresensi/Index', [
            'bulan' => $valid ? $bulan : null,
            'tahun' => $valid ? $tahun : null,
            'rows' => $rows,
            'fetched' => $fetched,
            'error' => $error,
            'can' => ['save' => $request->user()->can('page_SinkronisasiPresensi')],
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('page_SinkronisasiPresensi'), 403);

        $data = $request->validate([
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:2100'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.no_induk' => ['required', 'string', 'exists:pegawai,no_induk'],
            'rows.*.nominal_potongan' => ['required', 'integer', 'min:0'],
        ]);

        $periode = Carbon::create($data['tahun'], $data['bulan'], 1)->format('Y-m-d');

        foreach ($data['rows'] as $row) {
            PotonganKeterlambatan::updateOrCreate(
                ['no_induk' => $row['no_induk'], 'periode' => $periode],
                ['nominal_potongan' => $row['nominal_potongan']]
            );
        }

        return redirect()->route('sinkronisasi-presensi.index')
            ->with('status', count($data['rows']) . ' data potongan keterlambatan berhasil disimpan/diperbarui.');
    }
}
