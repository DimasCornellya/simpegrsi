<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regency extends Model
{
    protected $table = 'reg_regencies';
    protected $fillable = ['province_id', 'name'];
    protected $guarded = ['id'];
    protected $primaryKey = 'id';

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'regency', 'id');
    }

    public function district()
    {
        return $this->hasMany(District::class, 'regency_id', 'id');
    }
}
