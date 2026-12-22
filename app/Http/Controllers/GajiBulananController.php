<?php
namespace App\Http\Controllers;

use App\Models\GajiBulanan;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;

class GajiBulananController extends Controller {
    public function generateWithPeriod($bulan, $tahun) {
        DB::beginTransaction();
        try {
            if (GajiBulanan::whereMonth('periode', $bulan)->whereYear('periode', $tahun)->exists()) {
                return false;
            }

            $pegawaiList = Pegawai::all();

            foreach ($pegawaiList as $pegawai) {
                $gajiBulanan                 = new GajiBulanan();
                $gajiBulanan->no_induk     = $pegawai->no_induk;
                $gajiBulanan->periode        = "$tahun-$bulan-01";
                $gajiBulanan->gaji_pokok     = $gajiBulanan->getGajiPokok();
                $gajiBulanan->total_potongan = $gajiBulanan->hitungTotalPotongan();
                $gajiBulanan->sisa_gaji      = $gajiBulanan->hitungSisaGaji();
                $gajiBulanan->save();
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Gagal Generate Gaji: ' . $e->getMessage());
            return false;
        }
    }

}
