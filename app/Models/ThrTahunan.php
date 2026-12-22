<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ThrTahunan extends Model {
    use HasFactory;
    use SoftDeletes;
    protected $table = 'thr_tahunan';
    protected $guarded = ['id'];
    protected $fillable = [
        'no_induk',
        'periode_tahun',
        'jumlah_thr',
        'keterangan',
    ];

    public function pegawai() {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}