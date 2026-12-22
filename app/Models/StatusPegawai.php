<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusPegawai extends Model
{
    use HasFactory;
    // add table
    protected $table = 'status_pegawai';
    // add primary key
    protected $primaryKey = 'id_status_pegawai';
    // add fillable
    protected $fillable = ['id_status_pegawai', 'nama_status_pegawai'];
    // add guaded
    protected $guarded = ['id_status_pegawai'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'status_pegawai', 'id_status_pegawai');
    }
}
