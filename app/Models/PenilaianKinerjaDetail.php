<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianKinerjaDetail extends Model
{
    use HasFactory;

    protected $table = 'penilaian_kinerja_detail';

    protected $fillable = [
        'penilaian_kinerja_id',
        'item_sasaran_kinerja_id',
        'sumber_data',
        'capaian',
        'skor_akhir',
    ];

    /**
     * Relasi kembali ke data penilaian utama.
     */
    public function penilaianKinerja(): BelongsTo
    {
        return $this->belongsTo(PenilaianKinerja::class);
    }

    /**
     * Relasi ke data master item yang dinilai.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(ItemSasaranKinerja::class, 'item_sasaran_kinerja_id');
    }
}