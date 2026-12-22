<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    protected $table = 'reg_villages';
    protected $fillable = ['district_id', 'name'];
    protected $guarded = ['id'];
    protected $primaryKey = 'id';

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'village_id', 'id');
    }
}
