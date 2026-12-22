<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Jabatan;
use App\Models\JenjangPendidikan;
use App\Models\Pegawai;
use App\Models\Province;
use App\Models\Profesi;
use App\Models\Regency;
use App\Models\District;
use App\Models\Ruangan;
use App\Models\StatusPegawai;
use App\Models\Village;
use App\Models\Agama;
use App\Models\Berkas;
use App\Models\RiwayatAnak;
use App\Models\RiwayatDiklat;
use App\Models\RiwayatPendidikan;
use App\Models\RiwayatPernikahan;
use App\Models\Skkenaikan;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PegawaiExport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PegawaiController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Pegawai::class);
        $query = Pegawai::query()->with(['jabatan', 'ruangan', 'statusPegawaiForFilament']);
        if ($request->filled('q')) $query->where('nama_lengkap', 'like', '%' . $request->string('q') . '%');
        foreach (['ruangan' => 'id_ruangan', 'jabatan' => 'id_jabatan', 'status' => 'status_pegawai'] as $filter => $column) {
            if ($request->filled($filter)) $query->where($column, $request->input($filter));
        }
        $user = $request->user();

        return Inertia::render('Pegawai/Index', [
            'employees' => $query->orderBy('nama_lengkap')->paginate(20)->withQueryString(),
            'filters' => $request->only('q', 'ruangan', 'jabatan', 'status'),
            'options' => [
                'ruangan' => Ruangan::orderBy('nama_ruangan')->get(['id_ruangan as id', 'nama_ruangan as nama']),
                'jabatan' => Jabatan::orderBy('nama_jabatan')->get(['id_jabatan as id', 'nama_jabatan as nama']),
                'status' => StatusPegawai::orderBy('nama_status_pegawai')->get(['id_status_pegawai as id', 'nama_status_pegawai as nama']),
            ],
            'can' => ['create' => $user->can('create', Pegawai::class), 'update' => $user->can('update_pegawai'), 'delete' => $user->can('delete_pegawai'), 'view' => $user->can('view_any_pegawai')],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Pegawai::class);

        return Inertia::render('Pegawai/Form', ['employee' => null, 'options' => $this->options()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Pegawai::class);
        $data = $this->validated($request);
        if ($request->hasFile('pasfoto')) $data['pasfoto'] = $request->file('pasfoto')->store('foto_karyawan', 'public');
        Pegawai::create($data);

        return to_route('pegawai.index');
    }

    public function edit(Pegawai $pegawai): Response
    {
        Gate::authorize('update', $pegawai);

        return Inertia::render('Pegawai/Form', ['employee' => $pegawai, 'options' => $this->options(), 'relations' => $this->relations($pegawai)]);
    }

    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        Gate::authorize('update', $pegawai);
        $data = $this->validated($request, $pegawai);
        if ($request->hasFile('pasfoto')) {
            if ($pegawai->pasfoto) Storage::disk('public')->delete($pegawai->pasfoto);
            $data['pasfoto'] = $request->file('pasfoto')->store('foto_karyawan', 'public');
        }
        $pegawai->update($data);

        return to_route('pegawai.index');
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        Gate::authorize('delete', $pegawai);
        $pegawai->delete();

        return back();
    }

    private const PEGAWAI_RELATIONS = ['berkas', 'riwayat_anak', 'riwayat_diklat', 'riwayat_pendidikan', 'riwayat_pernikahan', 'sk_kenaikan'];

    private function relations(Pegawai $pegawai): array
    {
        return collect(self::PEGAWAI_RELATIONS)->mapWithKeys(fn ($name) => [$name => $pegawai->{$name}()->get()])->all();
    }

    public function saveRelation(Request $request, Pegawai $pegawai, string $relation): RedirectResponse
    {
        Gate::authorize('update', $pegawai);
        $config = [
            'berkas' => [Berkas::class, ['id_kategori_berkas' => 'required|exists:kategori_berkas,id_kategori_berkas', 'nama_berkas' => 'required|string|max:255', 'expired_at' => 'nullable|date', 'file' => 'required|file|mimes:pdf,jpg,jpeg,png']],
            'riwayat_anak' => [RiwayatAnak::class, ['nama_anak' => 'required|string|max:255', 'jk_anak' => 'required|in:L,P', 'kab_lahir' => 'required|string|max:255', 'tgl_lahir' => 'required|date', 'status' => 'required|in:Anak Kandung,Anak Angkat']],
            'riwayat_diklat' => [RiwayatDiklat::class, ['nama_diklat' => 'required|string|max:255', 'penyelenggara' => 'required|string|max:255', 'tahun_diklat' => 'required|digits:4']],
            'riwayat_pendidikan' => [RiwayatPendidikan::class, ['jenjang' => 'required|in:SD,SLTP,SLTA,D1,D2,D3,D4,S1,S2,S3,Profesi,Spesialis,Sub Spesialis', 'jurusan' => 'required|string|max:255', 'lembaga' => 'required|string|max:255', 'tahun_lulus' => ['required', 'integer', 'min:1900', 'max:'.date('Y')]]],
            'riwayat_pernikahan' => [RiwayatPernikahan::class, ['nama_lengkap' => 'required|string|max:255', 'kab_lahir' => 'required|string|max:255', 'tgl_lahir' => 'required|date', 'pekerjaan' => 'required|string|max:255', 'tgl_menikah' => 'required|date', 'pendidikan_terakhir' => 'required|string|max:255']],
            'sk_kenaikan' => [Skkenaikan::class, ['nama_berkas' => 'required|string|max:255', 'tgl_kenaikan_berikutnya' => 'required|date', 'file' => 'required|file|mimes:pdf|max:1024']],
        ];
        abort_unless(isset($config[$relation]), 404);
        [$model, $rules] = $config[$relation];
        $data = $request->validate($rules);
        if ($request->hasFile('file')) $data['file'] = $request->file('file')->store($relation === 'sk_kenaikan' ? 'sk_kenaikan' : 'berkas', 'public');
        $data['no_induk'] = $pegawai->no_induk;
        $model::create($data);
        return back();
    }

    public function deleteRelation(Pegawai $pegawai, string $relation, int $id): RedirectResponse
    {
        Gate::authorize('update', $pegawai);
        $models = ['berkas' => Berkas::class, 'riwayat_anak' => RiwayatAnak::class, 'riwayat_diklat' => RiwayatDiklat::class, 'riwayat_pendidikan' => RiwayatPendidikan::class, 'riwayat_pernikahan' => RiwayatPernikahan::class, 'sk_kenaikan' => Skkenaikan::class];
        abort_unless(isset($models[$relation]), 404);
        $record = $models[$relation]::where('no_induk', $pegawai->no_induk)->findOrFail($id);
        if (in_array($relation, ['berkas', 'sk_kenaikan'], true) && $record->file) Storage::disk('public')->delete($record->file);
        $record->delete();
        return back();
    }

    public function export()
    {
        Gate::authorize('viewAny', Pegawai::class);
        return Excel::download(new PegawaiExport, 'pegawai.xlsx');
    }

    private function options(): array
    {
        return [
            'province' => Province::orderBy('name')->get(['id', 'name']),
            'kategoriBerkas' => \App\Models\KategoriBerkas::orderBy('nama_kategori_berkas')->get(['id_kategori_berkas as id', 'nama_kategori_berkas as nama']),
            'agama' => Agama::orderBy('nama_agama')->get(['id_agama as id', 'nama_agama as nama']),
            'jenjang' => JenjangPendidikan::orderBy('nama_jenjang_pendidikan')->get(['id_jenjang_pendidikan as id', 'nama_jenjang_pendidikan as nama']),
            'profesi' => Profesi::orderBy('nama_profesi')->get(['id_profesi as id', 'nama_profesi as nama']),
            'bidang' => Bidang::orderBy('nama_bidang')->get(['id_bidang as id', 'nama_bidang as nama']),
            'jabatan' => Jabatan::orderBy('nama_jabatan')->get(['id_jabatan as id', 'nama_jabatan as nama']),
            'status' => StatusPegawai::orderBy('nama_status_pegawai')->get(['id_status_pegawai as id', 'nama_status_pegawai as nama']),
            'ruangan' => Ruangan::orderBy('nama_ruangan')->get(['id_ruangan as id', 'nama_ruangan as nama']),
            'regency' => Regency::orderBy('name')->get(['id', 'name']),
            'district' => District::orderBy('name')->get(['id', 'name']),
            'village' => Village::orderBy('name')->get(['id', 'name']),
        ];
    }

    private function validated(Request $request, ?Pegawai $pegawai = null): array
    {
        if ($pegawai && $request->input('no_induk') !== $pegawai->no_induk) {
            throw ValidationException::withMessages(['no_induk' => 'NIP tidak dapat diubah karena menjadi kunci relasi data pegawai.']);
        }
        return $request->validate([
            'no_induk' => ['required', 'string', 'max:255', $pegawai ? Rule::in([$pegawai->no_induk]) : Rule::unique('pegawai', 'no_induk')],
            'nik' => ['required', 'digits:16'], 'nama_lengkap' => ['required', 'string', 'max:255'],
            'kab_lahir' => ['required', 'string', 'max:255'], 'tgl_lahir' => ['required', 'date'],
            'jk' => ['required', Rule::in(['L', 'P'])], 'agama' => ['required', 'exists:agama,id_agama'],
            'status_pernikahan' => ['required', Rule::in(['M', 'BM', 'JD'])],
            'province' => ['required', 'exists:reg_provinces,id'],
            'regency' => ['required', Rule::exists('reg_regencies', 'id')->where('province_id', $request->input('province'))],
            'district' => ['required', Rule::exists('reg_districts', 'id')->where('regency_id', $request->input('regency'))],
            'village' => ['required', Rule::exists('reg_villages', 'id')->where('district_id', $request->input('district'))],
            'alamat' => ['required', 'string'], 'kode_pos' => ['required', 'digits:5'], 'telepon' => ['required', 'numeric'],
            'email' => ['required', 'email', 'max:255'], 'npwp' => ['nullable', 'numeric'],
            'id_jenjang_pendidikan' => ['required', 'exists:jenjang_pendidikan,id_jenjang_pendidikan'],
            'pend_terakhir' => ['required', 'string'], 'pasfoto' => ['nullable', 'image', 'max:5120'],
            'tmt' => ['nullable', 'date'], 'profesi' => ['required', 'exists:profesi,id_profesi'],
            'id_bidang' => ['required', 'exists:bidang,id_bidang'], 'id_jabatan' => ['required', 'exists:jabatan,id_jabatan'],
            'status_pegawai' => ['required', 'exists:status_pegawai,id_status_pegawai'], 'id_ruangan' => ['required', 'exists:ruangan,id_ruangan'],
            'tgl_kenaikan' => ['nullable', 'date'],
        ]);
    }
}
