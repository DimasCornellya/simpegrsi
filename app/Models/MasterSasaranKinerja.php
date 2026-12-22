<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterSasaranKinerja extends Model
{
    use HasFactory;
    use HasFactory, SoftDeletes;

    protected $table = 'master_sasaran_kinerja';

    protected $fillable = [
        'nama_kinerja',
        'bobot',
        'deskripsi',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ItemSasaranKinerja::class, 'master_sasaran_kinerja_id');
    }
}