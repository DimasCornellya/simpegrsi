<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisHonor extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'jenis_honor';
    protected $primaryKey = 'id_jenis_honor';
    protected $fillable = ['nama_jenis_honor'];

    public function honorBulanan()
    {
        return $this->hasMany(HonorBulanan::class, 'id_jenis_honor', 'id_jenis_honor');
    }
}
