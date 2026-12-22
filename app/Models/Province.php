<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'reg_provinces';
    protected $fillable = ['name'];
    protected $guarded = ['id'];
    protected $primaryKey = 'id';

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'province', 'id');
    }

    public function regencies()
    {
        return $this->hasMany(Regency::class, 'province_id', 'id');
    }
}
