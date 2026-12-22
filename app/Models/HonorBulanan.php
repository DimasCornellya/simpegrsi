<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HonorBulanan extends Model {
    use HasFactory;

    use SoftDeletes;

    protected $table = 'honor_bulanan';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'id_jenis_honor',
        'no_induk',
        'periode',
        'jumlah_honor_bruto',
        'total_potongan_honor',
        'jumlah_honor_netto',
        'status',
    ];

    protected $casts = [
        'periode' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::addGlobalScope('order', function ($builder) {
            $builder->orderBy('periode', 'desc');
        });
    }

    public function jenisHonor()
    {
        return $this->belongsTo(JenisHonor::class, 'id_jenis_honor');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }

    public function riwayatPotonganHonor()
    {
        return $this->hasMany(RiwayatPotonganHonor::class, 'honor_bulanan_id', 'id');
    }
}
