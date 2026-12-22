<?php

namespace App\Http\Controllers;

use App\Services\GajiDraftCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProsesGajiController extends Controller
{
    public function index(Request $request, GajiDraftCalculator $calculator): Response
    {
        Gate::authorize('viewAny', \App\Models\GajiBulanan::class);

        $bulan = (int) $request->query('bulan');
        $tahun = (int) $request->query('tahun');
        $valid = $bulan >= 1 && $bulan <= 12 && $tahun >= 1900 && $tahun <= 2100;

        return Inertia::render('ProsesGaji/Index', [
            'bulan' => $valid ? $bulan : null,
            'tahun' => $valid ? $tahun : null,
            'rows' => $valid ? $calculator->draft($bulan, $tahun) : [],
            'can' => [
                'save' => $request->user()->can('create', \App\Models\GajiBulanan::class),
            ],
        ]);
    }

    public function save(Request $request, GajiDraftCalculator $calculator)
    {
        Gate::authorize('create', \App\Models\GajiBulanan::class);

        $data = $request->validate([
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:2100'],
        ]);

        // Rows are recomputed server-side from the same sources, so a tampered
        // client payload can never change what is persisted.
        $rows = $calculator->draft($data['bulan'], $data['tahun']);
        $count = $calculator->save($rows, $data['bulan'], $data['tahun']);

        return redirect()->route('proses-gaji.index', ['bulan' => $data['bulan'], 'tahun' => $data['tahun']])
            ->with('status', "Data gaji {$count} pegawai berhasil disimpan.");
    }
}
