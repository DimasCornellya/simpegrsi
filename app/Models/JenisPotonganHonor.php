<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisPotonganHonor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jenis_potongan_honor';
    protected $primaryKey = 'id_jenis_potongan_honor';
    protected $fillable = [
        'nama_jenis_potongan_honor',
        'default_jumlah',
    ];

    protected $guarded = ['id_jenis_potongan_honor'];

    public function potonganHonorPegawai()
    {
        return $this->hasMany(PotonganHonorPegawai::class, 'id_jenis_potongan_honor', 'id_jenis_potongan_honor');
    }

    public function honorBulanan()
    {
        return $this->hasMany(HonorBulanan::class, 'id_jenis_potongan_honor', 'id_jenis_potongan_honor');
    }
}   