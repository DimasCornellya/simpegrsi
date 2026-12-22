<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPotonganHonor extends Model
{
    use HasFactory;

    protected $table = 'riwayat_potongan_honor';
    protected $guarded = ['id'];

    public function honorBulanan()
    {
        return $this->belongsTo(HonorBulanan::class, 'honor_bulanan_id');
    }
}