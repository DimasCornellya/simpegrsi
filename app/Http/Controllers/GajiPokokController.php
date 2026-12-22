<?php

namespace App\Http\Controllers;

use App\Models\GajiPokok;
use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class GajiPokokController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', GajiPokok::class);
        $user = request()->user();

        return Inertia::render('GajiPokok/Index', [
            'records' => GajiPokok::query()->with('pegawai:no_induk,nama_lengkap')->latest('id_gaji_pokok')->get(),
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'can' => [
                'create' => $user->can('create', GajiPokok::class),
                'update' => $user->can('update_gaji::pokok'),
                'delete' => $user->can('delete_gaji::pokok'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', GajiPokok::class);
        GajiPokok::create($this->validated($request));

        return back();
    }

    public function update(Request $request, GajiPokok $gajiPokok): RedirectResponse
    {
        Gate::authorize('update', $gajiPokok);
        $gajiPokok->update($this->validated($request));

        return back();
    }

    public function destroy(GajiPokok $gajiPokok): RedirectResponse
    {
        Gate::authorize('delete', $gajiPokok);
        $gajiPokok->delete();

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'no_induk' => ['required', 'exists:pegawai,no_induk'],
            'gaji_pokok' => ['required', 'integer', 'min:0'],
        ]);
    }
}
