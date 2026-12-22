<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    // add table
    protected $table = 'berkas';
    // add primary key
    protected $primaryKey = 'id_berkas';
    // add fillable
    protected $fillable = ['no_induk', 'id_kategori_berkas', 'nama_berkas', 'expired_at', 'file'];
    // add guarded
    protected $guarded = ['id_berkas'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }

    public function kategori_berkas()
    {
        return $this->belongsTo(KategoriBerkas::class, 'id_kategori_berkas', 'id_kategori_berkas');
    }
}
