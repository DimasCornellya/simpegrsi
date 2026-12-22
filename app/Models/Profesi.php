<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesi extends Model
{
    use HasFactory;
    // add table
    protected $table = 'profesi';
    // add primary key
    protected $primaryKey = 'id_profesi';
    // add fillable
    protected $fillable = ['id_profesi', 'nama_profesi'];
    // add guarded
    protected $guarded = ['id_profesi'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'profesi', 'id_profesi');
    }
}
