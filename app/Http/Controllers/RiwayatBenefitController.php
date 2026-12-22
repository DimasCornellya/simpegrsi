<?php

namespace App\Http\Controllers;

use App\Models\InsentifBulanan;
use App\Models\SlipHonor;
use App\Models\ThrTahunan;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class RiwayatBenefitController extends Controller
{
    public function honor(): Response
    {
        Gate::authorize('viewAny', SlipHonor::class);
        return Inertia::render('Benefit/Riwayat', [
            'title' => 'Riwayat Honor Saya',
            'kind' => 'honor',
            'records' => SlipHonor::query()->where('no_induk', request()->user()->no_induk)->with(['pegawai', 'detailSlipHonor', 'riwayatPotonganHonor'])->orderByDesc('periode')->paginate(20)->withQueryString(),
        ]);
    }

    public function insentif(): Response
    {
        Gate::authorize('viewAny', InsentifBulanan::class);
        return Inertia::render('Benefit/Riwayat', [
            'title' => 'Riwayat Insentif Saya',
            'kind' => 'insentif',
            'records' => InsentifBulanan::query()->where('no_induk', request()->user()->no_induk)->where('status', 'Final')->with(['pegawai', 'riwayatPotonganInsentif'])->orderByDesc('periode')->paginate(20)->withQueryString(),
        ]);
    }

    public function thr(): Response
    {
        Gate::authorize('viewAny', ThrTahunan::class);
        return Inertia::render('Benefit/Riwayat', [
            'title' => 'Riwayat THR Saya',
            'kind' => 'thr',
            'records' => ThrTahunan::query()->where('no_induk', request()->user()->no_induk)->with('pegawai')->orderByDesc('periode_tahun')->paginate(20)->withQueryString(),
        ]);
    }
}
