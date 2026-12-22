<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\DokumenKepegawaian;
use App\Models\GajiBulanan;
use App\Models\InsentifBulanan;
use App\Models\JenjangPendidikan;
use App\Models\Pegawai;
use App\Models\PenilaianKinerja;
use App\Models\Profesi;
use App\Models\Ruangan;
use App\Models\SlipHonor;
use App\Models\StatusPegawai;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    private const QUOTES = [
        'Bertakwalah kepada Allah di manapun engkau berada. - HR. Tirmidzi no. 1987',
        'Sebaik-baik manusia adalah yang paling bermanfaat bagi manusia lainnya. - HR. Ahmad 5/167',
        'Sesungguhnya bersama kesulitan ada kemudahan. - QS. Al-Insyirah: 6',
        'Barang siapa menempuh jalan mencari ilmu, Allah mudahkan jalannya ke surga. - HR. Muslim no. 2699',
        'Lakukan yang terbaik, dan serahkan hasilnya kepada Allah. - QS. Al-Imran: 159',
    ];

    public function index(): Response
    {
        $user = request()->user();
        $noInduk = $user->no_induk;
        $bulan = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i));

        $pendapatan = $bulan->map(fn (Carbon $month) => [
            'label' => $month->translatedFormat('M Y'),
            'gaji' => (float) GajiBulanan::where('no_induk', $noInduk)
                ->whereYear('periode', $month->year)->whereMonth('periode', $month->month)
                ->sum('sisa_gaji'),
            'insentif' => (float) InsentifBulanan::where('no_induk', $noInduk)
                ->where('status', 'Final')
                ->whereYear('periode', $month->year)->whereMonth('periode', $month->month)
                ->sum('jumlah_insentif_netto'),
            'honor' => (float) SlipHonor::where('no_induk', $noInduk)
                ->whereYear('periode', $month->year)->whereMonth('periode', $month->month)
                ->sum('total_honor_netto'),
        ])->all();

        $kinerja = $bulan->map(fn (Carbon $month) => [
            'label' => $month->translatedFormat('M Y'),
            'nilai' => (float) (PenilaianKinerja::where('pegawai_no_induk', $noInduk)
                ->where('status', 'Selesai')
                ->where('periode', $month->format('Y-m'))
                ->avg('total_skor_akhir') ?? 0),
        ])->all();

        $pensiun = Pegawai::query()->whereNotNull('tgl_lahir')->get(['no_induk', 'nama_lengkap', 'tgl_lahir', 'id_jabatan', 'id_ruangan'])
            ->filter(function (Pegawai $pegawai) {
                $umur = Carbon::parse($pegawai->tgl_lahir)->age;

                return $umur >= 57 && $umur < 58;
            })
            ->map(fn (Pegawai $pegawai) => [
                'no_induk' => $pegawai->no_induk,
                'nama_lengkap' => $pegawai->nama_lengkap,
                'jabatan' => $pegawai->jabatan?->nama_jabatan,
                'ruangan' => $pegawai->ruangan?->nama_ruangan,
                'sisa_masa_kerja' => $this->sisaWaktu(Carbon::parse($pegawai->tgl_lahir)->addYears(58)),
            ])->values()->all();

        return Inertia::render('Dashboard/Index', [
            'user' => ['name' => $user->name],
            'quote' => self::QUOTES[array_rand(self::QUOTES)],
            'stats' => [
                'pegawai' => Pegawai::count(),
                'laki_laki' => Pegawai::where('jk', 'L')->count(),
                'perempuan' => Pegawai::where('jk', 'P')->count(),
            ],
            'ruangan' => Ruangan::withCount('pegawai')->orderByDesc('pegawai_count')->limit(10)->get(['id_ruangan', 'nama_ruangan'])->map(fn ($r) => ['nama' => $r->nama_ruangan, 'jumlah' => $r->pegawai_count])->all(),
            'profesi' => Profesi::withCount('pegawai')->orderByDesc('pegawai_count')->limit(10)->get()->map(fn ($p) => ['nama' => $p->nama_profesi, 'jumlah' => $p->pegawai_count])->all(),
            'jenjang' => JenjangPendidikan::withCount('pegawai')->get()->map(fn ($j) => ['nama' => $j->nama_jenjang_pendidikan, 'jumlah' => $j->pegawai_count])->all(),
            'statusPegawai' => StatusPegawai::withCount('pegawai')->get()->map(fn ($s) => ['nama' => $s->nama_status_pegawai, 'jumlah' => $s->pegawai_count])->all(),
            'dokumenKadaluarsa' => Berkas::with('pegawai.jabatan')
                ->whereNotNull('expired_at')
                ->where('expired_at', '<=', now()->addMonths(3))
                ->where('expired_at', '>=', now())
                ->orderBy('expired_at')
                ->get()
                ->map(fn (Berkas $berkas) => [
                    'no_induk' => $berkas->pegawai?->no_induk,
                    'nama_lengkap' => $berkas->pegawai?->nama_lengkap,
                    'jabatan' => $berkas->pegawai?->jabatan?->nama_jabatan,
                    'nama_berkas' => $berkas->nama_berkas,
                    'expired_at' => $berkas->expired_at,
                    'sisa_waktu' => $this->sisaWaktu(Carbon::parse($berkas->expired_at)),
                ])->all(),
            'kenaikanBerkala' => Pegawai::with('jabatan')
                ->whereNotNull('tgl_kenaikan')
                ->where('tgl_kenaikan', '>', now()->subMonths(18))
                ->orderBy('tgl_kenaikan')
                ->get()
                ->map(fn (Pegawai $pegawai) => [
                    'no_induk' => $pegawai->no_induk,
                    'nama_lengkap' => $pegawai->nama_lengkap,
                    'jabatan' => $pegawai->jabatan?->nama_jabatan,
                    'tgl_kenaikan' => $pegawai->tgl_kenaikan,
                    'sisa_waktu' => now()->lt(Carbon::parse($pegawai->tgl_kenaikan))
                        ? $this->sisaWaktu(Carbon::parse($pegawai->tgl_kenaikan))
                        : 'Sudah lewat',
                ])->all(),
            'pensiun' => $pensiun,
            'pendapatan' => $pendapatan,
            'kinerja' => $kinerja,
            'dokumenKepegawaian' => DokumenKepegawaian::orderByDesc('nama_dokumen')->get(['id', 'nama_dokumen', 'file_path'])
                ->filter(fn (DokumenKepegawaian $dokumen) => $user->can('view', $dokumen))
                ->map(fn (DokumenKepegawaian $dokumen) => [
                    'id' => $dokumen->id,
                    'nama_dokumen' => $dokumen->nama_dokumen,
                    'download_url' => route('dokumen-kepegawaian.download', $dokumen),
                ])->all(),
        ]);
    }

    private function sisaWaktu(Carbon $target): string
    {
        $now = now();
        if ($now->gte($target)) {
            return 'Sudah lewat';
        }
        $diff = $now->diff($target);
        $months = $diff->m + ($diff->y * 12);
        $days = $diff->d;

        if ($months > 0 && $days > 0) {
            return $months.' bulan '.$days.' hari';
        }

        return $months > 0 ? $months.' bulan' : $days.' hari';
    }
}
