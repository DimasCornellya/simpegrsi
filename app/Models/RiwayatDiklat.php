<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatDiklat extends Model
{
    // add table
    protected $table = 'riwayat_diklat';
    // add primary key
    protected $primaryKey = 'id_diklat';
    // add fillable
    protected $fillable = ['no_induk', 'nama_diklat', 'penyelenggara', 'tahun_diklat'];
    // add guarded
    protected $guarded = ['id_diklat'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}
