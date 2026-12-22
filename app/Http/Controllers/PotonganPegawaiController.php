<?php

namespace App\Http\Controllers;

use App\Models\Potongan;
use App\Models\PotonganPegawai;

class PotonganPegawaiController extends EmployeeDeductionController
{
    protected function config(): array
    {
        return [
            'model' => PotonganPegawai::class,
            'amount' => 'jumlah',
            'amountLabel' => 'Jumlah',
            'option' => ['model' => Potongan::class, 'id' => 'id_potongan', 'name' => 'nama_potongan', 'amount' => 'default_jumlah', 'label' => 'Potongan'],
            'optionRelation' => 'potongan',
            'permission' => 'potongan::pegawai',
        ];
    }
}
