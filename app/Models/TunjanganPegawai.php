<?php
// app/Models/TunjanganPegawai.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TunjanganPegawai extends Model
{
    use HasFactory;
    use HasFactory, SoftDeletes;

    protected $table = 'tunjangan_pegawai';
    protected $primaryKey = 'id_tunjangan_pegawai';
    protected $guarded = ['id_tunjangan_pegawai'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }

    public function tunjangan()
    {
        return $this->belongsTo(Tunjangan::class, 'id_tunjangan');
    }
}