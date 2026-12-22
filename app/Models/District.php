<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'reg_districts';
    protected $fillable = ['regency_id', 'name'];
    protected $guarded = ['id'];
    protected $primaryKey = 'id';

    public function regency()
    {
        return $this->belongsTo(Regency::class, 'regency_id', 'id');
    }

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'district_id', 'id');
    }

    public function village()
    {
        return $this->hasMany(Village::class, 'district_id', 'id');
    }
}
