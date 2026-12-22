<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tunjangan extends Model
{
    use HasFactory;
    use HasFactory, SoftDeletes;

    protected $table = 'tunjangan';
    protected $primaryKey = 'id_tunjangan';
    protected $guarded = ['id_tunjangan'];

    public function tunjanganPegawai()
    {
        return $this->hasMany(TunjanganPegawai::class, 'id_tunjangan');
    }
}