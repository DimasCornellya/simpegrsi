<?php

namespace App\Http\Controllers;

use App\Models\PenilaianKinerja;
use App\Services\PenilaianKinerjaReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VerifikasiPenilaianController extends Controller
{
    public function index(Request $request, PenilaianKinerjaReport $report): Response
    {
        $user = $request->user();
        abort_unless($user->can('page_VerifikasiPenilaian'), 403);

        $records = PenilaianKinerja::with(['pegawai:no_induk,nama_lengkap', 'penilai:no_induk,nama_lengkap'])
            ->where('mengetahui_no_induk', $user->no_induk)
            ->where('status', 'Selesai')
            ->latest('created_at')
            ->get()
            ->map(fn (PenilaianKinerja $penilaian) => [
                'id' => $penilaian->id,
                'periode' => $penilaian->periode,
                'pegawai' => $penilaian->pegawai?->nama_lengkap,
                'penilai' => $penilaian->penilai?->nama_lengkap,
                'total_skor_akhir' => $penilaian->total_skor_akhir,
                'catatan_sanggahan' => $penilaian->catatan_sanggahan,
                'verified_at' => $penilaian->verified_at,
                'kategori' => $report->build($penilaian),
            ]);

        return Inertia::render('VerifikasiPenilaian/Index', [
            'records' => $records,
        ]);
    }

    public function verify(Request $request, PenilaianKinerja $penilaianKinerja): RedirectResponse
    {
        abort_unless($request->user()->can('page_VerifikasiPenilaian'), 403);
        abort_unless($penilaianKinerja->mengetahui_no_induk === $request->user()->no_induk, 403);

        if (is_null($penilaianKinerja->verified_at)) {
            $penilaianKinerja->update(['verified_at' => now()]);
        }

        return back();
    }
}
