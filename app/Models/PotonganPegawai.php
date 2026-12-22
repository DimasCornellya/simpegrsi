<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PotonganPegawai extends Model
{
    use HasFactory;
    use SoftDeletes;
    // add table
    protected $table = 'potongan_pegawai';
    // add primary key
    protected $primaryKey = 'id_potongan_pegawai';
    // add fillable
    protected $fillable = ['no_induk', 'id_potongan', 'jumlah'];
    // add guarded
    protected $guarded = ['id_potongan_pegawai'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function potongan()
    {
        return $this->belongsTo(Potongan::class, 'id_potongan', 'id_potongan');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}
