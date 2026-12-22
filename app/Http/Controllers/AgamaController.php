<?php

namespace App\Http\Controllers;

use App\Models\Agama;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class AgamaController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Agama::class);

        return Inertia::render('Agama/Index', [
            'agamas' => Agama::query()->orderBy('nama_agama')->get(['id_agama', 'nama_agama']),
            'can' => [
                'create' => request()->user()->can('create', Agama::class),
                'update' => request()->user()->can('update_agama'),
                'delete' => request()->user()->can('delete_agama'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Agama::class);
        Agama::create($request->validate(['nama_agama' => ['required', 'string', 'max:255']]));

        return back();
    }

    public function update(Request $request, Agama $agama): RedirectResponse
    {
        Gate::authorize('update', $agama);
        $agama->update($request->validate(['nama_agama' => ['required', 'string', 'max:255']]));

        return back();
    }

    public function destroy(Agama $agama): RedirectResponse
    {
        Gate::authorize('delete', $agama);
        $agama->delete();

        return back();
    }
}
