<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenjangPendidikan extends Model
{
    use HasFactory;
    use SoftDeletes;
    // add table
    protected $table = 'jenjang_pendidikan';
    // add primary key
    protected $primaryKey = 'id_jenjang_pendidikan';
    // add fillable
    protected $fillable = ['id_jenjang_pendidikan', 'nama_jenjang_pendidikan'];
    // add guaded
    protected $guarded = ['id_jenjang_pendidikan'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'id_jenjang_pendidikan', 'id_jenjang_pendidikan');
    }
}
