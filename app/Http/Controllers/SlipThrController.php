<?php
namespace App\Http\Controllers;

use App\Models\ThrTahunan;
use App\Settings\KaidoSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;

class SlipThrController extends Controller {
    public function cetak($id) {
        $namaBendahara = app(KaidoSetting::class)->nama_bendahara ?? '(...............................)';
        $thr           = ThrTahunan::with('pegawai')->findOrFail($id);
        abort_unless(auth()->user()->no_induk === $thr->no_induk || auth()->user()->can('view_thr::tahunan'), 403);
        $qr_code_link  = null;

        try {
            $response = Http::get('https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' . urlencode(route('slip-thr.cetak', $id)));
            if ($response->successful()) {
                $qr_code_link = 'data:image/png;base64,' . base64_encode($response->body());
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching QR code for THR slip: ' . $e->getMessage());
        }

        $pdf = Pdf::loadView('pdf.slip-thr', compact('thr', 'namaBendahara', 'qr_code_link'));
        return $pdf->download('Slip-THR-' . $thr->pegawai->nama_lengkap . '-' . $thr->periode_tahun . '.pdf');
    }
}