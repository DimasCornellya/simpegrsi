<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemSasaranKinerja extends Model
{
    use HasFactory;
    use HasFactory, SoftDeletes;

    protected $table = 'item_sasaran_kinerja';

    protected $fillable = [
        'master_sasaran_kinerja_id',
        'id_bidang',
        'nama_item',
        'deskripsi',
        'target',
    ];

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class, 'id_bidang');
    }

    public function master(): BelongsTo
    {
        return $this->belongsTo(MasterSasaranKinerja::class, 'master_sasaran_kinerja_id');
    }
}
