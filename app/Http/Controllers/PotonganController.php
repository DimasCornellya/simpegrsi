<?php

namespace App\Http\Controllers;

use App\Models\Potongan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PotonganController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Potongan::class);
        $user = request()->user();

        return Inertia::render('Potongan/Index', [
            'records' => Potongan::query()->orderBy('nama_potongan')->get(['id_potongan', 'nama_potongan', 'default_jumlah']),
            'can' => [
                'create' => $user->can('create', Potongan::class),
                'update' => $user->can('update_potongan'),
                'delete' => $user->can('delete_potongan'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Potongan::class);
        Potongan::create($this->validated($request));

        return back();
    }

    public function update(Request $request, Potongan $potongan): RedirectResponse
    {
        Gate::authorize('update', $potongan);
        $potongan->update($this->validated($request));

        return back();
    }

    public function destroy(Potongan $potongan): RedirectResponse
    {
        Gate::authorize('delete', $potongan);
        abort_if($potongan->potongan_pegawai()->exists(), 409, 'Potongan sedang digunakan pegawai.');
        $potongan->delete();

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_potongan' => ['required', 'string', 'max:255'],
            'default_jumlah' => ['required', 'integer', 'min:0'],
        ]);
    }
}
