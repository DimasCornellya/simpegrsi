<?php

namespace App\Http\Controllers;

use App\Models\PotonganInsentif;
use App\Models\PotonganInsentifPegawai;

class PotonganInsentifPegawaiController extends EmployeeDeductionController
{
    protected function config(): array
    {
        return [
            'model' => PotonganInsentifPegawai::class,
            'amount' => 'jumlah_potongan_insentif',
            'amountLabel' => 'Jumlah potongan',
            'option' => ['model' => PotonganInsentif::class, 'id' => 'id_potongan_insentif', 'name' => 'nama_potongan_insentif', 'amount' => 'default_potongan_insentif', 'label' => 'Potongan insentif'],
            'optionRelation' => 'potonganInsentif',
            'permission' => 'potongan::insentif::pegawai',
        ];
    }
}
