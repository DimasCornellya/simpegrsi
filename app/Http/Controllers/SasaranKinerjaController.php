<?php

namespace App\Http\Controllers;

use App\Models\MasterSasaranKinerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class SasaranKinerjaController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', MasterSasaranKinerja::class);
        $user = request()->user();

        return Inertia::render('SasaranKinerja/Index', [
            'records' => MasterSasaranKinerja::query()->withCount('items')->orderBy('nama_kinerja')->get(['id', 'nama_kinerja', 'bobot', 'deskripsi']),
            'can' => [
                'create' => $user->can('create', MasterSasaranKinerja::class),
                'update' => $user->can('update_sasaran::kinerja'),
                'delete' => $user->can('delete_sasaran::kinerja'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', MasterSasaranKinerja::class);
        MasterSasaranKinerja::create($this->validated($request));

        return back();
    }

    public function update(Request $request, MasterSasaranKinerja $sasaranKinerja): RedirectResponse
    {
        Gate::authorize('update', $sasaranKinerja);
        $sasaranKinerja->update($this->validated($request));

        return back();
    }

    public function destroy(MasterSasaranKinerja $sasaranKinerja): RedirectResponse
    {
        Gate::authorize('delete', $sasaranKinerja);
        abort_if($sasaranKinerja->items()->exists(), 409, 'Sasaran masih digunakan oleh item penilaian.');
        $sasaranKinerja->delete();

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_kinerja' => ['required', 'string', 'max:255'],
            'bobot' => ['required', 'numeric', 'min:0', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);
    }
}
