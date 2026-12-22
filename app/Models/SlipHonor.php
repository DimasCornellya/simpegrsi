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

class SlipHonor extends Model implements HasAllowedFields, HasAllowedFilters, HasAllowedSorts, HasAllowedIncludes
{
    use HasFactory, SoftDeletes;

    protected $table = 'slip_honor';
    protected $primaryKey = 'id_slip_honor';
    protected $guarded = ['id_slip_honor'];

    protected static function boot()
    {
        parent::boot();
        
        // static::addGlobalScope('order', function ($builder) {
        //     $builder->orderBy('periode', 'desc');
        // });
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }

    public function detailSlipHonor()
    {
        return $this->hasMany(DetailSlipHonor::class, 'id_slip_honor');
    }

    public function riwayatPotonganHonor()
    {
        return $this->hasMany(RiwayatPotonganHonor::class, 'id_slip_honor');
    }

    public static function getAllowedFields(): array
    {
        return [
            'id_slip_honor',
            'no_induk',
            'periode',
            'total_honor_bruto',
            'total_potongan_honor',
            'total_honor_netto',
            'created_at'
        ];
    }

    public static function getAllowedIncludes(): array
    {
        return [
            'pegawai',
            'detailSlipHonor',
            'riwayatPotonganHonor'
        ];
    }

    public static function getAllowedSorts(): array
    {
        return ['periode', 'total_honor_netto'];
    }

    public static function getAllowedFilters(): array
    {
        return [
            AllowedFilter::exact('no_induk'),
            AllowedFilter::scope('periode_dari'),
            AllowedFilter::scope('periode_sampai'),
        ];
    }

    public function scopePeriodeDari($query, $date)
    {
        return $query->where('periode', '>=', $date);
    }

    public function scopePeriodeSampai($query, $date)
    {
        return $query->where('periode', '<=', $date);
    }
}