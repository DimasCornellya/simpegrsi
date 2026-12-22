<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PemetaanPenilai extends Model
{
    use HasFactory;
use HasFactory, SoftDeletes;

    protected $table = 'pemetaan_penilai';

    protected $fillable = [
        'penilai_no_induk',
        'pegawai_no_induk',
    ];

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'penilai_no_induk', 'no_induk');
    }

    public function pegawaiYangDinilai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_no_induk', 'no_induk');
    }
}
