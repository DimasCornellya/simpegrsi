<?php

namespace App\Http\Controllers;

use App\Models\PenilaianKinerja;
use App\Services\PenilaianKinerjaReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PenilaianSayaController extends Controller
{
    public function index(Request $request, PenilaianKinerjaReport $report): Response
    {
        $user = $request->user();

        $records = PenilaianKinerja::with('penilai:no_induk,nama_lengkap')
            ->where('pegawai_no_induk', $user->no_induk)
            ->latest('tanggal_penilaian')
            ->get()
            ->map(fn (PenilaianKinerja $penilaian) => [
                'id' => $penilaian->id,
                'periode' => $penilaian->periode,
                'tanggal_penilaian' => $penilaian->tanggal_penilaian,
                'penilai' => $penilaian->penilai?->nama_lengkap,
                'total_skor_akhir' => $penilaian->total_skor_akhir,
                'status' => $penilaian->status,
                'catatan_sanggahan' => $penilaian->catatan_sanggahan,
                'verified_at' => $penilaian->verified_at,
                'kategori' => $report->build($penilaian),
            ]);

        return Inertia::render('PenilaianSaya/Index', [
            'records' => $records,
            'can' => ['sanggah' => $records->where('status', 'Menunggu Sanggahan')->isNotEmpty()],
        ]);
    }

    public function sanggah(Request $request, PenilaianKinerja $penilaianKinerja): RedirectResponse
    {
        abort_unless($penilaianKinerja->pegawai_no_induk === $request->user()->no_induk, 403);
        abort_unless($penilaianKinerja->status === 'Menunggu Sanggahan', 403);

        $data = $request->validate([
            'catatan_sanggahan' => ['required', 'string', 'max:2000'],
        ]);

        $penilaianKinerja->update(['catatan_sanggahan' => $data['catatan_sanggahan']]);

        return back();
    }
}
