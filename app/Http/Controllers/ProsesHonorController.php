<?php

namespace App\Http\Controllers;

use App\Models\SlipHonor;
use App\Services\HonorFinalizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProsesHonorController extends Controller
{
    public function index(Request $request, HonorFinalizationService $service): Response
    {
        Gate::authorize('viewAny', SlipHonor::class);

        $bulan = (int) $request->query('bulan');
        $tahun = (int) $request->query('tahun');
        $valid = $bulan >= 1 && $bulan <= 12 && $tahun >= 1900 && $tahun <= 2100;

        return Inertia::render('ProsesHonor/Index', [
            'bulan' => $valid ? $bulan : null,
            'tahun' => $valid ? $tahun : null,
            'rows' => $valid ? $service->draft($bulan, $tahun) : [],
            'can' => [
                'finalize' => $request->user()->can('create', SlipHonor::class),
            ],
        ]);
    }

    public function finalize(Request $request, HonorFinalizationService $service)
    {
        Gate::authorize('create', SlipHonor::class);

        $data = $request->validate([
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:2100'],
        ]);

        // Recomputed server-side so a tampered client payload cannot alter amounts.
        $rows = $service->draft($data['bulan'], $data['tahun']);
        $count = $service->finalize($rows, $data['bulan'], $data['tahun']);

        return redirect()->route('proses-honor.index', ['bulan' => $data['bulan'], 'tahun' => $data['tahun']])
            ->with('status', "Honor {$count} pegawai berhasil difinalisasi.");
    }
}
