<?php

namespace App\Http\Controllers;

use App\Models\GajiBulanan;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class RiwayatGajiController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', GajiBulanan::class);

        return Inertia::render('Gaji/Riwayat', [
            'records' => GajiBulanan::query()
                ->where('no_induk', request()->user()->no_induk)
                ->with(['pegawai', 'detailPotongan', 'riwayatTunjangan'])
                ->paginate(20)
                ->withQueryString(),
        ]);
    }
}
