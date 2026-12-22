<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Potongan;
use App\Models\PotonganPegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PotonganPegawaiController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', PotonganPegawai::class);
        $user = request()->user();
        $filters = request()->validate([
            'no_induk' => ['nullable', 'string', 'exists:pegawai,no_induk'],
            'id_potongan' => ['nullable', 'integer', 'exists:potongan,id_potongan'],
        ]);

        return Inertia::render('PotonganPegawai/Index', [
            'records' => PotonganPegawai::query()
                ->with(['pegawai:no_induk,nama_lengkap', 'potongan:id_potongan,nama_potongan'])
                ->when($filters['no_induk'] ?? null, fn ($query, $value) => $query->where('no_induk', $value))
                ->when($filters['id_potongan'] ?? null, fn ($query, $value) => $query->where('id_potongan', $value))
                ->orderByDesc('id_potongan_pegawai')
                ->get(),
            'filters' => ['no_induk' => $filters['no_induk'] ?? '', 'id_potongan' => $filters['id_potongan'] ?? ''],
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'deductions' => Potongan::query()->orderBy('nama_potongan')->get(['id_potongan', 'nama_potongan', 'default_jumlah']),
            'can' => [
                'create' => $user->can('create', PotonganPegawai::class),
                'update' => $user->can('update_potongan::pegawai'),
                'delete' => $user->can('delete_potongan::pegawai'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', PotonganPegawai::class);
        PotonganPegawai::create($this->validated($request));

        return back();
    }

    public function update(Request $request, PotonganPegawai $potonganPegawai): RedirectResponse
    {
        Gate::authorize('update', $potonganPegawai);
        $potonganPegawai->update($this->validated($request));

        return back();
    }

    public function destroy(PotonganPegawai $potonganPegawai): RedirectResponse
    {
        Gate::authorize('delete', $potonganPegawai);
        $potonganPegawai->delete();

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'no_induk' => ['required', 'exists:pegawai,no_induk'],
            'id_potongan' => ['required', 'integer', 'exists:potongan,id_potongan'],
            'jumlah' => ['required', 'integer', 'min:0'],
        ]);
    }
}
