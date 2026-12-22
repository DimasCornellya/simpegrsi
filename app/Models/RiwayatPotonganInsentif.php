<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPotonganInsentif extends Model
{
    // add table
    protected $table = 'riwayat_potongan_insentif';
    // add primary key
    protected $primaryKey = 'id';
    // add fillable
    protected $fillable = ['insentif_bulanan_id', 'nama_potongan', 'jumlah_potongan'];
    // add guarded
    protected $guarded = ['id'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at'];
}
