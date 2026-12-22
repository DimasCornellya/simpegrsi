<?php
// app/Models/RiwayatTunjanganGaji.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatTunjanganGaji extends Model
{
    use HasFactory;

    protected $table = 'riwayat_tunjangan_gaji';
    protected $guarded = ['id'];

    public function gajiBulanan()
    {
        return $this->belongsTo(GajiBulanan::class, 'id_gaji_bulanan');
    }

    public function tunjangan()
    {
        return $this->belongsTo(Tunjangan::class, 'id_tunjangan');
    }
}