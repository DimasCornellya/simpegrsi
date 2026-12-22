<?php

namespace App\Http\Controllers;

use App\Models\SlipHonor;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Settings\KaidoSetting;
use Illuminate\Support\Facades\Http;
use Terbilang;

class SlipHonorController extends Controller {
    public function cetak($id) {
        $namaBendahara = app(KaidoSetting::class)->nama_bendahara ?? '(...............................)';
        $slip = SlipHonor::with(['pegawai', 'detailSlipHonor', 'riwayatPotonganHonor'])->findOrFail($id);
        abort_unless(auth()->user()->no_induk === $slip->no_induk || auth()->user()->can('view_slip::honor'), 403);
        $qr_code_link = null;
        try {
            $response = Http::get('https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' . urlencode(route('slip-honor.cetak', $id)));
            if ($response->successful()) $qr_code_link = 'data:image/png;base64,' . base64_encode($response->body());
        } catch (\Exception $e) { \Log::error('Error fetching QR code for honor slip: ' . $e->getMessage()); }
        $pdf = Pdf::loadView('pdf.slip-honor', compact('slip', 'namaBendahara', 'qr_code_link'));
        return $pdf->download('Slip-Honor-' . $slip->pegawai->nama_lengkap . ' - ' . $slip->periode . '.pdf');
    }
}