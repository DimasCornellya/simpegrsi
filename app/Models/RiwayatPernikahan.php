<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPernikahan extends Model
{
    protected $table = 'riwayat_pernikahan';

    protected $primaryKey = 'id_riwayat_pernikahan';
    // add fillable
    protected $fillable = [
        'no_induk',
        'nama_lengkap',
        'kab_lahir',
        'tgl_lahir',
        'pekerjaan',
        'tgl_menikah',
        'pendidikan_terakhir'
    ];
    // add guarded
    protected $guarded = ['id_riwayat_pernikahan'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}
