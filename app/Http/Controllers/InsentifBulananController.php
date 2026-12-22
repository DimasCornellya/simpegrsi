<?php

namespace App\Http\Controllers;

use App\Models\InsentifBulanan;
use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class InsentifBulananController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', InsentifBulanan::class);
        $filters = $request->validate([
            'no_induk' => ['sometimes', 'nullable', 'exists:pegawai,no_induk'],
            'periode' => ['sometimes', 'nullable', 'date_format:Y-m'],
            'status' => ['sometimes', 'nullable', 'in:Draft,Final'],
        ]);
        $query = InsentifBulanan::query()->with('pegawai:no_induk,nama_lengkap')->orderByDesc('periode')->orderByDesc('id');
        if (! empty($filters['no_induk'])) $query->where('no_induk', $filters['no_induk']);
        if (! empty($filters['periode'])) $query->whereBetween('periode', [$filters['periode'].'-01', date('Y-m-t', strtotime($filters['periode'].'-01'))]);
        if (! empty($filters['status'])) $query->where('status', $filters['status']);
        $user = $request->user();

        return Inertia::render('InsentifBulanan/Index', [
            'records' => $query->get(),
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'filters' => ['no_induk' => $filters['no_induk'] ?? '', 'periode' => $filters['periode'] ?? '', 'status' => $filters['status'] ?? ''],
            'can' => ['create' => $user->can('create_slip::insentif'), 'update' => $user->can('update_slip::insentif'), 'delete' => $user->can('delete_slip::insentif')],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', InsentifBulanan::class);
        InsentifBulanan::create([...$this->validated($request), 'status' => 'Draft']);
        return back();
    }

    public function update(Request $request, InsentifBulanan $insentifBulanan): RedirectResponse
    {
        Gate::authorize('update', $insentifBulanan);
        $insentifBulanan->update($this->validated($request));
        return back();
    }

    public function destroy(InsentifBulanan $insentifBulanan): RedirectResponse
    {
        Gate::authorize('delete', $insentifBulanan);
        $insentifBulanan->delete();
        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'no_induk' => ['required', 'exists:pegawai,no_induk'],
            'periode' => ['required', 'date'],
            'jumlah_insentif_bruto' => ['required', 'integer', 'min:0'],
            'total_potongan_insentif' => ['required', 'integer', 'min:0'],
            'jumlah_insentif_netto' => ['required', 'integer', 'min:0'],
        ]);
    }
}
