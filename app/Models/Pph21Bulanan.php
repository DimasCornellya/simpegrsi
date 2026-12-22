<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pph21Bulanan extends Model
{
    use HasFactory;
    protected $table = 'pph21_bulanan';
    protected $guarded = ['id'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }
}
