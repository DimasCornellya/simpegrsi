<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jabatan extends Model
{
    use HasFactory;
    // soft delete
    use SoftDeletes;
    // add table
    protected $table = 'jabatan';
    // add primary key
    protected $primaryKey = 'id_jabatan';
    // add fillable
    protected $fillable = ['id_jabatan', 'nama_jabatan'];
    // add guaded
    protected $guarded = ['id_jabatan'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'id_jabatan', 'id_jabatan');
    }
}
