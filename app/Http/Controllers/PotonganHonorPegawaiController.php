<?php

namespace App\Http\Controllers;

use App\Models\JenisPotonganHonor;
use App\Models\PotonganHonorPegawai;

class PotonganHonorPegawaiController extends EmployeeDeductionController
{
    protected function config(): array
    {
        return [
            'model' => PotonganHonorPegawai::class,
            'amount' => 'jumlah_potongan_honor',
            'amountLabel' => 'Jumlah potongan',
            'option' => ['model' => JenisPotonganHonor::class, 'id' => 'id_jenis_potongan_honor', 'name' => 'nama_jenis_potongan_honor', 'amount' => 'default_jumlah', 'label' => 'Jenis potongan honor'],
            'optionRelation' => 'jenisPotonganHonor',
            'permission' => 'potongan::honor::pegawai',
        ];
    }
}
