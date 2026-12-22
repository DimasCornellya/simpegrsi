<?php

namespace App\Http\Controllers;

use App\Models\GajiBulanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Settings\KaidoSetting;
use Illuminate\Support\Facades\Http;

class SlipGajiController extends Controller
{
    public function cetak($id)
    {
        $namaBendahara = app(KaidoSetting::class)->nama_bendahara ?? '(...............................)';

        $gaji = GajiBulanan::with(['pegawai', 'detailPotongan'])->findOrFail($id);
        abort_unless(auth()->user()->no_induk === $gaji->no_induk || auth()->user()->can('view_gaji::bulanan'), 403);

        $qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' . urlencode(url('/slip-gaji/' . $id . '/cetak'));
        $qr_code_link = null;

        try {
            $response = Http::get($qrApiUrl);
            if ($response->successful()) {
                $imageData = $response->body();
                $qr_code_link = 'data:image/png;base64,' . base64_encode($imageData);
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching QR code: ' . $e->getMessage());
            $qr_code_link = null;
        }

        $pdf = Pdf::loadView('pdf.slip-gaji', compact('gaji', 'namaBendahara', 'qr_code_link'));
        return $pdf->download('Slip Gaji ' . $gaji->pegawai->nama_lengkap . '.pdf');
    }
}