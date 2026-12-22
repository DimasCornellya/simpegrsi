<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\PemetaanPenilai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PemetaanPenilaiController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', PemetaanPenilai::class);
        $user = request()->user();

        return Inertia::render('PemetaanPenilai/Index', [
            'mappings' => PemetaanPenilai::query()->with(['penilai:no_induk,nama_lengkap', 'pegawaiYangDinilai:no_induk,nama_lengkap'])->latest('id')->get(),
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'can' => [
                'create' => $user->can('create', PemetaanPenilai::class),
                'update' => $user->can('update_pemetaan::penilai'),
                'delete' => $user->can('delete_pemetaan::penilai'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', PemetaanPenilai::class);
        PemetaanPenilai::create($this->validated($request));

        return back();
    }

    public function update(Request $request, PemetaanPenilai $pemetaanPenilai): RedirectResponse
    {
        Gate::authorize('update', $pemetaanPenilai);
        $pemetaanPenilai->update($this->validated($request));

        return back();
    }

    public function destroy(PemetaanPenilai $pemetaanPenilai): RedirectResponse
    {
        Gate::authorize('delete', $pemetaanPenilai);
        $pemetaanPenilai->delete();

        return back();
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'penilai_no_induk' => ['required', 'string', 'different:pegawai_no_induk', 'exists:pegawai,no_induk,deleted_at,NULL'],
            'pegawai_no_induk' => ['required', 'string', 'exists:pegawai,no_induk,deleted_at,NULL'],
        ]);
        if (PemetaanPenilai::withTrashed()->where('penilai_no_induk', $data['penilai_no_induk'])->where('pegawai_no_induk', $data['pegawai_no_induk'])->when($request->route('pemetaanPenilai'), fn ($query, $record) => $query->whereKeyNot($record->id))->exists()) {
            throw ValidationException::withMessages(['pegawai_no_induk' => 'Pemetaan penilai dan pegawai tersebut sudah ada.']);
        }

        return $data;
    }
}
