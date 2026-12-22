<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agama extends Model
{
    use HasFactory;
    public $timestamps = false;
    // add table
    protected $table = 'agama';
    // add primary key
    protected $primaryKey = 'id_agama';
    // add fillable
    protected $fillable = ['id_agama', 'nama_agama'];
    // add guaded
    protected $guarded = ['id_agama'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function getRouteKeyName()
    {
        return 'id_agama';
    }

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'agama', 'id_agama');
    }
}
