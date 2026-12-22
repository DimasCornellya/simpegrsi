<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PotonganInsentif extends Model
{
    use SoftDeletes;
    // add table
    protected $table = 'potongan_insentif';
    // add primary key
    protected $primaryKey = 'id_potongan_insentif';
    // add fillable
    protected $fillable = ['nama_potongan_insentif', 'default_potongan_insentif'];
    // add guarded
    protected $guarded = ['id_potongan_insentif'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function potonganInsentifPegawai()
    {
        return $this->hasMany(PotonganInsentifPegawai::class, 'id_potongan_insentif', 'id_potongan_insentif');
    }
}
