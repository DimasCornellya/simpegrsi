<?php
namespace App\Http\Controllers;

use App\Models\PenilaianKinerja;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PenilaianKinerjaController extends Controller {
    public function print(PenilaianKinerja $penilaianKinerja) {
        abort_unless(
            in_array(auth()->user()->no_induk, [
                $penilaianKinerja->pegawai_no_induk,
                $penilaianKinerja->penilai_no_induk,
                $penilaianKinerja->mengetahui_no_induk,
            ], true) || auth()->user()->can('view_penilaian::kinerja'),
            403
        );
        $penilaianKinerja->load(['pegawai', 'penilai', 'mengetahui', 'details.item.master']);
        $detailsByCategory = $penilaianKinerja->details->groupBy('item.master.id');

        $qr_code_base64 = null;

        // Hanya buat QR code jika sudah diverifikasi
        if ($penilaianKinerja->verified_at) {
            $qrData = "Dokumen Terverifikasi Oleh : \n" .
            "Kabid / Kabag : " . ($penilaianKinerja->mengetahui->nama_lengkap ?? '') . "\n" .
            "Nama: " . ($penilaianKinerja->pegawai->nama_lengkap ?? '') . "\n" .
            "Periode: " . $penilaianKinerja->periode . "\n" .
            "Skor Akhir: " . number_format($penilaianKinerja->total_skor_akhir, 2) . "\n" .
            "Diverifikasi pada: " . \Carbon\Carbon::parse($penilaianKinerja->verified_at)->translatedFormat('d-m-Y H:i');

            $qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=' . urlencode($qrData);

            try {
                // Ambil gambar dari API
                $response = Http::get($qrApiUrl);
                if ($response->successful()) {
                    // Encode gambar menjadi base64
                    $imageData      = $response->body();
                    $qr_code_base64 = 'data:image/png;base64,' . base64_encode($imageData);
                }
            } catch (\Exception $e) {
                Log::error('Error fetching QR code: ' . $e->getMessage());
                $qr_code_base64 = null;
            }
        }

        $data = [
            'record'            => $penilaianKinerja,
            'detailsByCategory' => $detailsByCategory,
            'qr_code_base64'    => $qr_code_base64,
        ];

        $pdf      = Pdf::loadView('pdf.penilaian-kinerja', $data);
        $fileName = 'Penilaian Kinerja - ' . $penilaianKinerja->pegawai->nama_lengkap . ' - ' . $penilaianKinerja->periode . '.pdf';

        return $pdf->download($fileName);
    }
}
