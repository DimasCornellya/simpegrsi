<?php

namespace App\Http\Controllers;

use App\Models\InsentifBulanan;
use App\Services\InsentifFinalizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProsesInsentifController extends Controller
{
    public function index(Request $request, InsentifFinalizationService $service): Response
    {
        Gate::authorize('viewAny', InsentifBulanan::class);

        $bulan = (int) $request->query('bulan');
        $tahun = (int) $request->query('tahun');
        $valid = $bulan >= 1 && $bulan <= 12 && $tahun >= 1900 && $tahun <= 2100;

        return Inertia::render('ProsesInsentif/Index', [
            'bulan' => $valid ? $bulan : null,
            'tahun' => $valid ? $tahun : null,
            'rows' => $valid ? $service->draft($bulan, $tahun) : [],
            'can' => [
                'finalize' => $request->user()->can('update', new InsentifBulanan()),
            ],
        ]);
    }

    public function finalize(Request $request, InsentifFinalizationService $service)
    {
        Gate::authorize('update', new InsentifBulanan());

        $data = $request->validate([
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:2100'],
        ]);

        $rows = $service->draft($data['bulan'], $data['tahun']);
        $count = $service->finalize($rows);

        return redirect()->route('proses-insentif.index', ['bulan' => $data['bulan'], 'tahun' => $data['tahun']])
            ->with('status', "Insentif {$count} pegawai berhasil difinalisasi.");
    }
}
