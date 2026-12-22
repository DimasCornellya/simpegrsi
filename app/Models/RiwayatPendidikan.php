<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPendidikan extends Model
{
    protected $table = 'riwayat_pendidikan';

    protected $primaryKey = 'id_riwayat_pendidikan';
    // add fillable
    protected $fillable = [
        'no_induk',
        'jenjang',
        'jurusan',
        'lembaga',
        'tahun_lulus'
    ];
    // add guarded
    protected $guarded = ['id_riwayat_pendidikan'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}
