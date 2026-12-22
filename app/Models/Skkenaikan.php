<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skkenaikan extends Model
{
    // add table
    protected $table = 'sk_kenaikan';
    // add primary key
    protected $primaryKey = 'id_sk_kenaikan';
    // add fillable
    protected $fillable = ['no_induk', 'nama_berkas', 'tgl_kenaikan_berikutnya', 'file'];
    // add guarded
    protected $guarded = ['id_sk_kenaikan'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'file' => 'array',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }

}
