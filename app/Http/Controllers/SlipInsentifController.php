<?php

namespace App\Http\Controllers;

use App\Models\InsentifBulanan;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Settings\KaidoSetting;
use Illuminate\Support\Facades\Http;

class SlipInsentifController extends Controller
{
    public function cetak($id)
    {
        $namaBendahara = app(KaidoSetting::class)->nama_bendahara ?? '(...............................)';

        $insentif = InsentifBulanan::with(['pegawai', 'riwayatPotonganInsentif'])->findOrFail($id);
        abort_unless(auth()->user()->no_induk === $insentif->no_induk || auth()->user()->can('view_slip::insentif'), 403);

        $qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' . urlencode(route('slip-insentif.cetak', $id));
        $qr_code_link = null;

        try {
            $response = Http::get($qrApiUrl);
            if ($response->successful()) {
                $imageData = $response->body();
                $qr_code_link = 'data:image/png;base64,' . base64_encode($imageData);
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching QR code for incentive slip: ' . $e->getMessage());
            $qr_code_link = null;
        }

        $pdf = Pdf::loadView('pdf.slip-insentif', compact('insentif', 'namaBendahara', 'qr_code_link'));
        
        return $pdf->download('Slip-Insentif-' . $insentif->pegawai->nama_lengkap . '.pdf');
    }
}