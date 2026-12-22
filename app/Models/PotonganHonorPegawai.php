<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PotonganHonorPegawai extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'potongan_honor_pegawai';
    protected $primaryKey = 'id_potongan_honor';
    protected $fillable = [
        'id_jenis_potongan_honor',
        'no_induk',
        'jumlah_potongan_honor',
    ];

    public function jenisPotonganHonor()
    {
        return $this->belongsTo(JenisPotonganHonor::class, 'id_jenis_potongan_honor');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}