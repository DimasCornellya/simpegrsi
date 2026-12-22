<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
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
        'jenis-honor' => ['model' => \App\Models\JenisHonor::class, 'field' => 'nama_jenis_honor', 'id' => 'id_jenis_honor', 'label' => 'Jenis Honor'],
        'potongan' => ['model' => \App\Models\Potongan::class, 'field' => 'nama_potongan', 'id' => 'id_potongan', 'label' => 'Potongan Gaji', 'amount' => ['field' => 'default_jumlah', 'label' => 'Jumlah Default'], 'usage' => ['model' => \App\Models\PotonganPegawai::class, 'foreign' => 'id_potongan']],
        'jenis-potongan-honor' => ['model' => \App\Models\JenisPotonganHonor::class, 'field' => 'nama_jenis_potongan_honor', 'id' => 'id_jenis_potongan_honor', 'label' => 'Jenis Potongan Honor', 'amount' => ['field' => 'default_jumlah', 'label' => 'Jumlah Default']],
        'potongan-insentif' => ['model' => \App\Models\PotonganInsentif::class, 'field' => 'nama_potongan_insentif', 'id' => 'id_potongan_insentif', 'label' => 'Potongan Insentif', 'amount' => ['field' => 'default_potongan_insentif', 'label' => 'Jumlah Default']],
    ];

    private function config(string $lookup): array
    {
        abort_unless(isset(self::LOOKUPS[$lookup]), 404);

        return self::LOOKUPS[$lookup];
    }

    private function rules(array $config): array
    {
        $rules = [$config['field'] => ['required', 'string', 'max:255']];
        if (isset($config['amount'])) $rules[$config['amount']['field']] = ['required', 'integer', 'min:0'];

        return $rules;
    }

    public function index(string $lookup): Response
    {
        $config = $this->config($lookup);
        $model = $config['model'];
        Gate::authorize('viewAny', $model);
        $stem = str_replace('-', '::', $lookup);
        $columns = [$config['id'], $config['field'], ...array_values(array_filter([$config['amount']['field'] ?? null]))];

        return Inertia::render('Lookup/Index', [
            'lookup' => $lookup,
            'label' => $config['label'],
            'field' => $config['field'],
            'idField' => $config['id'],
            'amountField' => $config['amount']['field'] ?? null,
            'amountLabel' => $config['amount']['label'] ?? null,
            'records' => $model::query()->orderBy($config['field'])->get($columns),
            'can' => [
                'create' => request()->user()->can('create', $model),
                'update' => request()->user()->can('update_'.$stem),
                'delete' => request()->user()->can('delete_'.$stem),
            ],
        ]);
    }

    public function store(Request $request, string $lookup)
    {
        $config = $this->config($lookup);
        Gate::authorize('create', $config['model']);
        $config['model']::create($request->validate($this->rules($config)));

        return back();
    }

    public function update(Request $request, string $lookup, string $id)
    {
        $config = $this->config($lookup);
        $record = $config['model']::findOrFail($id);
        Gate::authorize('update', $record);
        $record->update($request->validate($this->rules($config)));

        return back();
    }

    public function destroy(string $lookup, string $id)
    {
        $config = $this->config($lookup);
        $record = $config['model']::findOrFail($id);
        Gate::authorize('delete', $record);
        if ($lookup === 'bidang') abort_if(Pegawai::where('id_bidang', $record->getKey())->exists(), 409, 'Data sedang digunakan pegawai.');
        if (isset($config['usage'])) abort_if($config['usage']['model']::where($config['usage']['foreign'], $record->getKey())->exists(), 409, 'Data sedang digunakan.');
        elseif (method_exists($record, 'pegawai')) abort_if($record->pegawai()->exists(), 409, 'Data sedang digunakan pegawai.');
        $record->delete();

        return back();
    }
}
