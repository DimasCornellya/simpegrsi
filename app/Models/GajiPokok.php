<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GajiPokok extends Model
{
    use HasFactory;
    use HasFactory, SoftDeletes;
    // add table
    protected $table = 'gaji_pokok';
    // add primary key
    protected $primaryKey = 'id_gaji_pokok';
    // add fillable
    protected $fillable = ['id_gaji_pokok', 'no_induk', 'gaji_pokok'];
    // add guarded
    protected $guarded = ['id_gaji_pokok'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}
