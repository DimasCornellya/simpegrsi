<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pph21Bulanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class Pph21BulananController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Pph21Bulanan::class);
        $user = request()->user();
        $filters = request()->validate([
            'no_induk' => ['nullable', 'string', 'exists:pegawai,no_induk'],
            'periode' => ['nullable', 'date_format:Y-m'],
        ]);

        return Inertia::render('Pph21/Index', [
            'records' => Pph21Bulanan::query()
                ->with('pegawai:no_induk,nama_lengkap')
                ->when($filters['no_induk'] ?? null, fn ($query, $value) => $query->where('no_induk', $value))
                ->when($filters['periode'] ?? null, fn ($query, $value) => $query->whereBetween('periode', ["{$value}-01", date('Y-m-t', strtotime("{$value}-01"))]))
                ->latest('periode')
                ->latest('id')
                ->get(),
            'filters' => ['no_induk' => $filters['no_induk'] ?? '', 'periode' => $filters['periode'] ?? ''],
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'can' => [
                'create' => $user->can('create', Pph21Bulanan::class),
                'update' => $user->can('update_pph21::bulanan'),
                'delete' => $user->can('delete_pph21::bulanan'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Pph21Bulanan::class);
        Pph21Bulanan::create($this->validated($request));

        return back();
    }

    public function update(Request $request, Pph21Bulanan $pph21Bulanan): RedirectResponse
    {
        Gate::authorize('update', $pph21Bulanan);
        $pph21Bulanan->update($this->validated($request));

        return back();
    }

    public function destroy(Pph21Bulanan $pph21Bulanan): RedirectResponse
    {
        Gate::authorize('delete', $pph21Bulanan);
        $pph21Bulanan->delete();

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'no_induk' => ['required', 'exists:pegawai,no_induk'],
            'periode' => ['required', 'date'],
            'jumlah_pph21' => ['required', 'integer', 'min:0'],
        ]);
    }
}
