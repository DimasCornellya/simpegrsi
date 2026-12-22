<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PenilaianKinerja extends Model
{
    use HasFactory;
    use HasFactory, SoftDeletes;

    protected $table = 'penilaian_kinerja';

    protected $fillable = [
        'periode',
        'tanggal_penilaian',
        'pegawai_no_induk',
        'penilai_no_induk',
        'mengetahui_no_induk',
        'status',
        'catatan_sanggahan',
        'verified_at',
        'total_skor_akhir',
    ];

    /**
     * Relasi ke detail-detail penilaian (skor per item).
     */
    public function details(): HasMany
    {
        return $this->hasMany(PenilaianKinerjaDetail::class);
    }

    /**
     * Relasi ke data pegawai yang dinilai.
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_no_induk', 'no_induk');
    }

    /**
     * Relasi ke data pegawai yang menilai.
     */
    public function penilai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'penilai_no_induk', 'no_induk');
    }

    /**
     * Relasi ke data pegawai yang mengetahui.
     */
    public function mengetahui(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'mengetahui_no_induk', 'no_induk');
    }
}