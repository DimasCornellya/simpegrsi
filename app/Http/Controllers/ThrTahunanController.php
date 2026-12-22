<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\ThrTahunan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ThrTahunanController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', ThrTahunan::class);
        $user = $request->user();
        $filters = $request->validate([
            'no_induk' => ['sometimes', 'nullable', 'exists:pegawai,no_induk'],
            'periode_tahun' => ['sometimes', 'nullable', 'integer'],
        ]);

        $records = ThrTahunan::query()->with('pegawai:no_induk,nama_lengkap')->latest('id');
        $records->when($filters['no_induk'] ?? null, fn ($query, $value) => $query->where('no_induk', $value));
        $records->when($filters['periode_tahun'] ?? null, fn ($query, $value) => $query->where('periode_tahun', $value));

        return Inertia::render('Thr/Index', [
            'records' => $records->get(),
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'filters' => $filters,
            'can' => [
                'create' => $user->can('create', ThrTahunan::class),
                'update' => $user->can('update_thr::tahunan'),
                'delete' => $user->can('delete_thr::tahunan'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', ThrTahunan::class);
        ThrTahunan::create($this->validated($request));

        return back();
    }

    public function update(Request $request, ThrTahunan $thrTahunan): RedirectResponse
    {
        Gate::authorize('update', $thrTahunan);
        $thrTahunan->update($this->validated($request));

        return back();
    }

    public function destroy(ThrTahunan $thrTahunan): RedirectResponse
    {
        Gate::authorize('delete', $thrTahunan);
        $thrTahunan->delete();

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'no_induk' => ['required', 'exists:pegawai,no_induk'],
            'periode_tahun' => ['required', 'integer', 'min:1900', 'max:2100'],
            'jumlah_thr' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
