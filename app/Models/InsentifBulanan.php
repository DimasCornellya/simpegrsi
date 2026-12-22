<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Rupadana\ApiService\Contracts\HasAllowedFields;
use Rupadana\ApiService\Contracts\HasAllowedFilters;
use Rupadana\ApiService\Contracts\HasAllowedIncludes;
use Rupadana\ApiService\Contracts\HasAllowedSorts;
use Spatie\QueryBuilder\AllowedFilter;

class InsentifBulanan extends Model implements HasAllowedFields, HasAllowedFilters, HasAllowedSorts, HasAllowedIncludes {
    use SoftDeletes, HasFactory;

    protected $table = 'insentif_bulanan';

    protected $guarded = ['id'];

    public function pegawai() {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }

    public function riwayatPotonganInsentif() {
        return $this->hasMany(RiwayatPotonganInsentif::class, 'insentif_bulanan_id', 'id');
    }

    public static function getAllowedFields(): array {
        return [
            'id',
            'no_induk',
            'periode',
            'status',
            'jumlah_insentif_bruto',
            'total_potongan_insentif',
            'jumlah_insentif_netto',
            'created_at',
        ];
    }

    public static function getAllowedIncludes(): array {
        return [
            'pegawai',
            'riwayatPotonganInsentif',
        ];
    }

    public static function getAllowedSorts(): array {
        return [
            'periode',
            'jumlah_insentif_netto',
            'created_at',
        ];
    }

    public static function getAllowedFilters(): array {
        return [
            AllowedFilter::exact('no_induk'),
            AllowedFilter::scope('periode_dari'),
            AllowedFilter::scope('periode_sampai'),
        ];
    }

    public function scopePeriodeDari($query, $date) {
        return $query->where('periode', '>=', $date);
    }

    public function scopePeriodeSampai($query, $date) {
        return $query->where('periode', '<=', $date);
    }
}
