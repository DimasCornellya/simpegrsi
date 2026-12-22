<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Potongan extends Model
{
    use HasFactory;
    use SoftDeletes;
    // add table
    protected $table = 'potongan';
    // add primary key
    protected $primaryKey = 'id_potongan';
    // add fillable
    protected $fillable = ['id_potongan', 'nama_potongan', 'default_jumlah'];
    // add guarded
    protected $guarded = ['id_potongan'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function potongan_pegawai()
    {
        return $this->hasMany(PotonganPegawai::class, 'id_potongan', 'id_potongan');
    }

    public function pegawai()
    {
        return $this->belongsToMany(Pegawai::class, 'potongan_pegawai', 'id_potongan', 'no_induk');
    }

}
