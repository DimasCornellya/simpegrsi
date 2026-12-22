<?php

namespace App\Http\Controllers;

use App\Models\DokumenKepegawaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DokumenKepegawaianController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', DokumenKepegawaian::class);
        $user = request()->user();

        return Inertia::render('DokumenKepegawaian/Index', [
            'documents' => DokumenKepegawaian::query()->latest('id')->get(['id', 'nama_dokumen']),
            'can' => [
                'create' => $user->can('create', DokumenKepegawaian::class),
                'update' => $user->can('update_dokumen::kepegawaian'),
                'delete' => $user->can('delete_dokumen::kepegawaian'),
                'view' => $user->can('view_dokumen::kepegawaian'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', DokumenKepegawaian::class);
        $data = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240'],
        ]);
        $path = $request->file('file')->store('dokumen_kepegawaian', 'local');
        try {
            DokumenKepegawaian::create(['nama_dokumen' => $data['nama_dokumen'], 'file_path' => $path]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return back();
    }

    public function update(Request $request, DokumenKepegawaian $dokumenKepegawaian): RedirectResponse
    {
        Gate::authorize('update', $dokumenKepegawaian);
        $data = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240'],
        ]);

        if ($request->hasFile('file')) {
            $oldPath = $dokumenKepegawaian->file_path;
            $data['file_path'] = $request->file('file')->store('dokumen_kepegawaian', 'local');
        }

        $dokumenKepegawaian->update(array_filter($data, fn ($value) => $value !== null));
        if (isset($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        return back();
    }

    public function destroy(DokumenKepegawaian $dokumenKepegawaian): RedirectResponse
    {
        Gate::authorize('delete', $dokumenKepegawaian);
        $path = $dokumenKepegawaian->file_path;
        $dokumenKepegawaian->delete();
        Storage::disk('local')->delete($path);

        return back();
    }

    public function download(DokumenKepegawaian $dokumenKepegawaian): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        Gate::authorize('view', $dokumenKepegawaian);
        $disk = Storage::disk('local');
        abort_unless($dokumenKepegawaian->file_path && $disk->exists($dokumenKepegawaian->file_path), 404);

        return $disk->download($dokumenKepegawaian->file_path, Str::slug($dokumenKepegawaian->nama_dokumen).'.pdf', ['Content-Type' => 'application/pdf']);
    }
}
