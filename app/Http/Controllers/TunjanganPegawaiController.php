<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Tunjangan;
use App\Models\TunjanganPegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class TunjanganPegawaiController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', TunjanganPegawai::class);
        $user = request()->user();
        $filters = request()->validate([
            'no_induk' => ['nullable', 'string', 'exists:pegawai,no_induk'],
            'id_tunjangan' => ['nullable', 'integer', 'exists:tunjangan,id_tunjangan'],
        ]);

        return Inertia::render('TunjanganPegawai/Index', [
            'records' => TunjanganPegawai::query()
                ->with(['pegawai:no_induk,nama_lengkap', 'tunjangan:id_tunjangan,nama_tunjangan'])
                ->when($filters['no_induk'] ?? null, fn ($query, $value) => $query->where('no_induk', $value))
                ->when($filters['id_tunjangan'] ?? null, fn ($query, $value) => $query->where('id_tunjangan', $value))
                ->orderByDesc('id_tunjangan_pegawai')
                ->get(),
            'filters' => ['no_induk' => $filters['no_induk'] ?? '', 'id_tunjangan' => $filters['id_tunjangan'] ?? ''],
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'allowances' => Tunjangan::query()->orderBy('nama_tunjangan')->get(['id_tunjangan', 'nama_tunjangan']),
            'can' => [
                'create' => $user->can('create', TunjanganPegawai::class),
                'update' => $user->can('update_tunjangan::pegawai'),
                'delete' => $user->can('delete_tunjangan::pegawai'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', TunjanganPegawai::class);
        TunjanganPegawai::create($this->validated($request));

        return back();
    }

    public function update(Request $request, TunjanganPegawai $tunjanganPegawai): RedirectResponse
    {
        Gate::authorize('update', $tunjanganPegawai);
        $tunjanganPegawai->update($this->validated($request));

        return back();
    }

    public function destroy(TunjanganPegawai $tunjanganPegawai): RedirectResponse
    {
        Gate::authorize('delete', $tunjanganPegawai);
        $tunjanganPegawai->delete();

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'no_induk' => ['required', 'exists:pegawai,no_induk'],
            'id_tunjangan' => ['required', 'integer', 'exists:tunjangan,id_tunjangan'],
            'nominal_tunjangan' => ['required', 'integer', 'min:0'],
        ]);
    }
}
