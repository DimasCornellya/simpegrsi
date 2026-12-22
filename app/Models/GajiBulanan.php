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

class GajiBulanan extends Model implements HasAllowedFields, HasAllowedFilters, HasAllowedSorts, HasAllowedIncludes
{
    use HasFactory, SoftDeletes;

    protected $table      = 'gaji_bulanan';
    protected $primaryKey = 'id_gaji_bulanan';
    protected $fillable   = ['no_induk', 'periode', 'gaji_pokok', 'total_tunjangan', 'total_pendapatan', 'total_potongan', 'sisa_gaji'];

    public static function boot() {
        parent::boot();
        static::addGlobalScope('order', function ($builder) {
            $builder->orderBy('periode', 'desc');
        });
    }

    public function pegawai() {
        return $this->belongsTo(Pegawai::class, 'no_induk', 'no_induk');
    }

    public function hitungTotalPotongan() {
        return PotonganPegawai::where('no_induk', $this->no_induk)->sum('jumlah');
    }

    public function getGajiPokok() {
        return GajiPokok::where('no_induk', $this->no_induk)->value('gaji_pokok') ?? 0;
    }

    public function hitungSisaGaji() {
        return $this->getGajiPokok() - $this->hitungTotalPotongan();
    }

    public function detailPotongan() {
        return $this->hasMany(DetailGajiPotongan::class, 'id_gaji_bulanan', 'id_gaji_bulanan');
    }

    public function riwayatTunjangan()
    {
        return $this->hasMany(RiwayatTunjanganGaji::class, 'id_gaji_bulanan');
    }

    public static function getAllowedFields(): array
    {
        return [
            'id_gaji_bulanan',
            'no_induk',
            'periode',
            'gaji_pokok',
            'total_tunjangan',
            'total_pendapatan',
            'total_potongan',
            'sisa_gaji',
            'created_at'
        ];
    }

    public static function getAllowedIncludes(): array
    {
        return [
            'pegawai',
            'detailPotongan',
            'riwayatTunjangan'
        ];
    }

    public static function getAllowedSorts(): array
    {
        return ['periode', 'sisa_gaji'];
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
