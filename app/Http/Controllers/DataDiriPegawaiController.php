<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class DataDiriPegawaiController extends Controller
{
    public function index(): Response|RedirectResponse
    {
        $user = request()->user();
        if (! $user->no_induk) {
            abort(403, 'Anda tidak memiliki akses atau data pegawai tidak terhubung.');
        }

        $pegawai = Pegawai::with([
            'agama_pdf', 'profesi_pdf', 'jabatan_pdf', 'status_pegawai_pdf', 'jenjang_pendidikan_pdf', 'ruangan_pdf',
            'province_pdf', 'regency_pdf', 'district_pdf', 'village_pdf',
            'riwayat_pendidikan', 'riwayat_diklat', 'riwayat_pernikahan', 'riwayat_anak',
            'berkas.kategori_berkas', 'sk_kenaikan',
        ])->where('no_induk', $user->no_induk)->first();

        if (! $pegawai) {
            return redirect()->route('dashboard')->with('error', 'Data pegawai tidak ditemukan.');
        }

        return Inertia::render('DataDiri/Index', [
            'pegawai' => [
                'no_induk' => $pegawai->no_induk,
                'nik' => $pegawai->nik,
                'nama_lengkap' => $pegawai->nama_lengkap,
                'kab_lahir' => $pegawai->kab_lahir,
                'tgl_lahir' => $pegawai->tgl_lahir,
                'jk' => $pegawai->jk === 'L' ? 'Laki-laki' : 'Perempuan',
                'agama' => $pegawai->agama_pdf?->nama_agama,
                'status_pernikahan' => match ($pegawai->status_pernikahan) {
                    'M' => 'Menikah', 'BM' => 'Belum Menikah', 'JD' => 'Janda/Duda', default => $pegawai->status_pernikahan,
                },
                'npwp' => $pegawai->npwp,
                'alamat' => $pegawai->alamat,
                'desa' => $pegawai->village_pdf?->name,
                'kecamatan' => $pegawai->district_pdf?->name,
                'kabupaten' => $pegawai->regency_pdf?->name,
                'provinsi' => $pegawai->province_pdf?->name,
                'kode_pos' => $pegawai->kode_pos,
                'telepon' => $pegawai->telepon,
                'email' => $pegawai->email,
                'profesi' => $pegawai->profesi_pdf?->nama_profesi,
                'jabatan' => $pegawai->jabatan_pdf?->nama_jabatan,
                'status_pegawai' => $pegawai->status_pegawai_pdf?->nama_status_pegawai,
                'ruangan' => $pegawai->ruangan_pdf?->nama_ruangan,
                'tmt' => $pegawai->tmt,
                'tgl_kenaikan' => $pegawai->tgl_kenaikan,
                'jenjang_pendidikan' => $pegawai->jenjang_pendidikan_pdf?->nama_jenjang_pendidikan,
                'pend_terakhir' => $pegawai->pend_terakhir,
                'pasfoto' => $pegawai->pasfoto ? Storage::url($pegawai->pasfoto) : null,
                'riwayat_pendidikan' => $pegawai->riwayat_pendidikan->map(fn ($r) => [
                    'jenjang' => $r->jenjang, 'jurusan' => $r->jurusan, 'lembaga' => $r->lembaga, 'tahun_lulus' => $r->tahun_lulus,
                ])->all(),
                'riwayat_diklat' => $pegawai->riwayat_diklat->map(fn ($r) => [
                    'nama_diklat' => $r->nama_diklat, 'penyelenggara' => $r->penyelenggara, 'tahun_diklat' => $r->tahun_diklat,
                ])->all(),
                'riwayat_pernikahan' => $pegawai->riwayat_pernikahan->map(fn ($r) => [
                    'nama_lengkap' => $r->nama_lengkap, 'pekerjaan' => $r->pekerjaan, 'tgl_menikah' => $r->tgl_menikah,
                ])->all(),
                'riwayat_anak' => $pegawai->riwayat_anak->map(fn ($r) => [
                    'nama_anak' => $r->nama_anak, 'jk_anak' => $r->jk_anak === 'L' ? 'Laki-laki' : 'Perempuan',
                    'tgl_lahir' => $r->tgl_lahir, 'status' => $r->status,
                ])->all(),
                'berkas' => $pegawai->berkas->map(fn ($b) => [
                    'id' => $b->id_berkas,
                    'nama_berkas' => $b->nama_berkas,
                    'kategori' => $b->kategori_berkas?->nama_kategori_berkas,
                    'expired_at' => $b->expired_at,
                    'url' => $b->file ? Storage::url($b->file) : null,
                ])->all(),
                'sk_kenaikan' => $pegawai->sk_kenaikan->map(fn ($s) => [
                    'id' => $s->id_sk_kenaikan,
                    'nama_berkas' => $s->nama_berkas,
                    'tgl_kenaikan_berikutnya' => $s->tgl_kenaikan_berikutnya,
                    'url' => $s->file ? Storage::url(is_array($s->file) ? reset($s->file) : $s->file) : null,
                ])->all(),
            ],
            'exportUrl' => route('pegawai.export.pdf', $pegawai->no_induk),
        ]);
    }
}
