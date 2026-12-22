<?php
namespace App\Http\Controllers;

use App\Models\Pegawai;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PegawaiPDFController extends Controller {
    public function exportPdf($id) {
        $pegawai = Pegawai::with(['jabatan_pdf', 'agama_pdf', 'status_pegawai_pdf', 'ruangan_pdf'])
            ->where('no_induk', $id)
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.pegawai', compact('pegawai'));

        return $pdf->download('Data Pegawai ' . $pegawai->no_induk . '.pdf');
    }
}
