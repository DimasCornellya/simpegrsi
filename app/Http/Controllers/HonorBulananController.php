<?php

namespace App\Http\Controllers;

use App\Models\HonorBulanan;
use App\Models\JenisHonor;
use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class HonorBulananController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', HonorBulanan::class);
        $filters = $request->validate([
            'no_induk' => ['sometimes', 'nullable', 'exists:pegawai,no_induk'],
            'id_jenis_honor' => ['sometimes', 'nullable', 'exists:jenis_honor,id_jenis_honor'],
            'periode' => ['sometimes', 'nullable', 'date_format:Y-m'],
        ]);
        $records = HonorBulanan::query()->with(['pegawai:no_induk,nama_lengkap', 'jenisHonor']);
        if (! empty($filters['no_induk'])) $records->where('no_induk', $filters['no_induk']);
        if (! empty($filters['id_jenis_honor'])) $records->where('id_jenis_honor', $filters['id_jenis_honor']);
        if (! empty($filters['periode'])) $records->whereBetween('periode', ["{$filters['periode']}-01", date('Y-m-t', strtotime("{$filters['periode']}-01"))]);
        $user = $request->user();

        return Inertia::render('HonorBulanan/Index', [
            'records' => $records->orderByDesc('periode')->orderByDesc('id')->get(),
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'jenisHonor' => JenisHonor::query()->orderBy('nama_jenis_honor')->get(['id_jenis_honor', 'nama_jenis_honor']),
            'filters' => $filters,
            'can' => ['create' => $user->can('create', HonorBulanan::class), 'update' => $user->can('update_honor::bulanan'), 'delete' => $user->can('delete_honor::bulanan')],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', HonorBulanan::class);
        $data = $this->validated($request);
        HonorBulanan::create($data + ['status' => 'Draft']);
        return back();
    }

    public function update(Request $request, HonorBulanan $honorBulanan): RedirectResponse
    {
        Gate::authorize('update', $honorBulanan);
        $honorBulanan->update($this->validated($request));
        return back();
    }

    public function destroy(HonorBulanan $honorBulanan): RedirectResponse
    {
        Gate::authorize('delete', $honorBulanan);
        $honorBulanan->delete();
        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'id_jenis_honor' => ['required', 'integer', 'exists:jenis_honor,id_jenis_honor'],
            'no_induk' => ['required', 'exists:pegawai,no_induk'],
            'periode' => ['required', 'date'],
            'jumlah_honor_bruto' => ['required', 'integer', 'min:0'],
        ]);
    }
}
