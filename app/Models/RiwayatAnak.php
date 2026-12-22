<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatAnak extends Model
{
    protected $table = 'riwayat_anak';

    protected $primaryKey = 'id_riwayat_anak';
    // add fillable
    protected $fillable = [
        'no_induk',
        'nama_anak',
        'jk_anak',
        'kab_lahir',
        'tgl_lahir',
        'status'
    ];
    // add guarded
    protected $guarded = ['id_riwayat_anak'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}
