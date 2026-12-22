<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailGajiPotongan extends Model
{
    use HasFactory;
    protected $table = 'detail_gaji_potongan';
    protected $guarded = ['id_detail_potongan'];
}