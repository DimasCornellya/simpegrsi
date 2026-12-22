<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ruangan extends Model
{
    use HasFactory;
    use SoftDeletes;
    // add table
    protected $table = 'ruangan';
    // add primary key
    protected $primaryKey = 'id_ruangan';
    // add fillable
    protected $fillable = ['id_ruangan', 'nama_ruangan'];
    // add guaded
    protected $guarded = ['id_ruangan'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'id_ruangan', 'id_ruangan');
    }
}
