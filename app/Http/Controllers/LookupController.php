<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class LookupController extends Controller
{
    private const LOOKUPS = [
        'bidang' => ['model' => \App\Models\Bidang::class, 'field' => 'nama_bidang', 'id' => 'id_bidang', 'label' => 'Bidang'],
        'jabatan' => ['model' => \App\Models\Jabatan::class, 'field' => 'nama_jabatan', 'id' => 'id_jabatan', 'label' => 'Jabatan'],
        'ruangan' => ['model' => \App\Models\Ruangan::class, 'field' => 'nama_ruangan', 'id' => 'id_ruangan', 'label' => 'Ruangan'],
        'status-pegawai' => ['model' => \App\Models\StatusPegawai::class, 'field' => 'nama_status_pegawai', 'id' => 'id_status_pegawai', 'label' => 'Status Pegawai'],
        'jenjang-pendidikan' => ['model' => \App\Models\JenjangPendidikan::class, 'field' => 'nama_jenjang_pendidikan', 'id' => 'id_jenjang_pendidikan', 'label' => 'Jenjang Pendidikan'],
        'profesi' => ['model' => \App\Models\Profesi::class, 'field' => 'nama_profesi', 'id' => 'id_profesi', 'label' => 'Profesi'],
        'kategori-berkas' => ['model' => \App\Models\KategoriBerkas::class, 'field' => 'nama_kategori_berkas', 'id' => 'id_kategori_berkas', 'label' => 'Kategori Berkas'],
        'tunjangan' => ['model' => \App\Models\Tunjangan::class, 'field' => 'nama_tunjangan', 'id' => 'id_tunjangan', 'label' => 'Tunjangan'],
    ];

    private function config(string $lookup): array { abort_unless(isset(self::LOOKUPS[$lookup]), 404); return self::LOOKUPS[$lookup]; }

    public function index(string $lookup): Response
    {
        $c = $this->config($lookup); $model = $c['model']; Gate::authorize('viewAny', $model);
        $stem = str_replace('-', '::', $lookup);
        return Inertia::render('Lookup/Index', ['lookup' => $lookup, 'label' => $c['label'], 'field' => $c['field'], 'idField' => $c['id'], 'records' => $model::query()->orderBy($c['field'])->get([$c['id'], $c['field']]), 'can' => ['create' => request()->user()->can('create', $model), 'update' => request()->user()->can('update_'.$stem), 'delete' => request()->user()->can('delete_'.$stem)]]);
    }

    public function store(Request $request, string $lookup)
    {
        $c = $this->config($lookup); Gate::authorize('create', $c['model']); $c['model']::create($request->validate([$c['field'] => ['required', 'string', 'max:255']])); return back();
    }

    public function update(Request $request, string $lookup, string $id)
    {
        $c = $this->config($lookup); $record = $c['model']::findOrFail($id); Gate::authorize('update', $record); $record->update($request->validate([$c['field'] => ['required', 'string', 'max:255']])); return back();
    }

    public function destroy(string $lookup, string $id)
    {
        $c = $this->config($lookup); $record = $c['model']::findOrFail($id); Gate::authorize('delete', $record); if ($lookup === 'bidang') abort_if(\App\Models\Pegawai::where('id_bidang', $record->getKey())->exists(), 409, 'Data sedang digunakan pegawai.');
        if (method_exists($record, 'pegawai')) abort_if($record->pegawai()->exists(), 409, 'Data sedang digunakan pegawai.'); $record->delete(); return back();
    }
}
