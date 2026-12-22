<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PotonganInsentifPegawai extends Model
{
    use SoftDeletes;
    // add table
    protected $table = 'potongan_insentif_pegawai';
    // add primary key
    protected $primaryKey = 'id_potongan_insentif_pegawai';
    // add fillable
    protected $fillable = ['id_potongan_insentif', 'no_induk', 'jumlah_potongan_insentif'];
    // add guarded
    protected $guarded = ['id_potongan_insentif_pegawai'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function potonganInsentif()
    {
        return $this->belongsTo(PotonganInsentif::class, 'id_potongan_insentif', 'id_potongan_insentif');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}
