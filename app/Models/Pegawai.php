<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Rupadana\ApiService\Contracts\HasAllowedFields;
use Rupadana\ApiService\Contracts\HasAllowedFilters;
use Rupadana\ApiService\Contracts\HasAllowedIncludes;
use Rupadana\ApiService\Contracts\HasAllowedSorts;
use Spatie\QueryBuilder\AllowedFilter;

class Pegawai extends Model implements HasAllowedFields, HasAllowedFilters, HasAllowedSorts, HasAllowedIncludes {
    use HasFactory;
    use SoftDeletes;
    protected $table      = 'pegawai';
    protected $primaryKey = 'no_induk';
    public $keyType       = 'string';
    protected $fillable   = ['no_induk', 'nik', 'nama_lengkap', 'jk', 'kab_lahir', 'tgl_lahir', 'agama', 'status_pernikahan', 'province', 'regency', 'district', 'village', 'alamat', 'kode_pos', 'telepon', 'email', 'npwp', 'pend_terakhir', 'id_jabatan', 'pasfoto', 'tmt', 'status_pegawai', 'id_ruangan', 'id_jenjang_pendidikan', 'profesi', 'tgl_kenaikan'];
    public $incrementing  = false;
    // public $agamaPilihan;
    // public $jabatan;
    // public $statusPegawai;
    // public $ruangan;
    // public $user;
    protected $guarded = ['no_induk'];
    protected $hidden  = ['created_at', 'updated_at', 'deleted_at'];

    public function agamaPilihan() {
        return $this->belongsTo(Agama::class, 'agama', 'id_agama');
    }

    public function agama_pdf() {
        return $this->belongsTo(Agama::class, 'agama', 'id_agama');
    }

    public function jabatan() {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    public function jabatan_pdf() {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    public function statusPegawai() {
        return $this->belongsTo(StatusPegawai::class, 'status_pegawai', 'id_status_pegawai');
    }

    public function statusPegawai_pdf() {
        return $this->belongsTo(StatusPegawai::class, 'status_pegawai', 'id_status_pegawai');
    }

    public function status_pegawai_pdf() {
        return $this->belongsTo(StatusPegawai::class, 'status_pegawai', 'id_status_pegawai');
    }

    public function ruangan() {
        return $this->belongsTo(Ruangan::class, 'id_ruangan', 'id_ruangan');
    }

    public function jenjangPendidikan() {
        return $this->belongsTo(JenjangPendidikan::class, 'id_jenjang_pendidikan', 'id_jenjang_pendidikan');
    }

    public function jenjangPendidikan_pdf() {
        return $this->belongsTo(JenjangPendidikan::class, 'id_jenjang_pendidikan', 'id_jenjang_pendidikan');
    }

    public function jenjang_pendidikan_pdf() {
        return $this->belongsTo(JenjangPendidikan::class, 'id_jenjang_pendidikan', 'id_jenjang_pendidikan');
    }

    public function ruangan_pdf() {
        return $this->belongsTo(Ruangan::class, 'id_ruangan', 'id_ruangan');
    }

    public function user() {
        return $this->hasOne(User::class, 'no_induk', 'no_induk');
    }

    public function berkas() {
        return $this->hasMany(Berkas::class, 'no_induk', 'no_induk');
    }

    public function riwayat_pernikahan() {
        return $this->hasMany(RiwayatPernikahan::class, 'no_induk', 'no_induk');
    }

    public function riwayat_pendidikan() {
        return $this->hasMany(RiwayatPendidikan::class, 'no_induk', 'no_induk');
    }

    public function riwayat_anak() {
        return $this->hasMany(RiwayatAnak::class, 'no_induk', 'no_induk');
    }

    public function riwayat_diklat() {
        return $this->hasMany(RiwayatDiklat::class, 'no_induk', 'no_induk');
    }

    public function potongan_pegawai() {
        return $this->hasMany(PotonganPegawai::class, 'no_induk', 'no_induk');
    }

    public function potonganPegawai() {
        return $this->hasMany(PotonganPegawai::class, 'no_induk', 'no_induk');
    }

    public function gaji_pokok() {
        return $this->hasOne(GajiPokok::class, 'no_induk', 'no_induk');
    }

    public function gajiPokok() {
        return $this->hasOne(GajiPokok::class, 'no_induk', 'no_induk');
    }

    public function sk_kenaikan() {
        return $this->hasMany(Skkenaikan::class, 'no_induk', 'no_induk');
    }

    public function provinceRelation() {
        return $this->belongsTo(Province::class, 'province', 'id');
    }

    public function regencyRelation() {
        return $this->belongsTo(Regency::class, 'regency', 'id');
    }

    public function districtRelation() {
        return $this->belongsTo(District::class, 'district', 'id');
    }

    public function villageRelation() {
        return $this->belongsTo(Village::class, 'village', 'id');
    }

    public function profesiRelation() {
        return $this->belongsTo(Profesi::class, 'profesi', 'id_profesi');
    }

    // public function province() {
    //     return $this->belongsTo(Province::class, 'province', 'id');
    // }

    // public function regency() {
    //     return $this->belongsTo(Regency::class, 'regency', 'id');
    // }

    // public function district() {
    //     return $this->belongsTo(District::class, 'district', 'id');
    // }

    // public function village() {
    //     return $this->belongsTo(Village::class, 'village', 'id');
    // }

    // public function profesi() {
    //     return $this->belongsTo(Profesi::class, 'profesi', 'id_profesi');
    // }

    public function province_pdf() {
        return $this->belongsTo(Province::class, 'province', 'id');
    }

    public function regency_pdf() {
        return $this->belongsTo(Regency::class, 'regency', 'id');
    }

    public function district_pdf() {
        return $this->belongsTo(District::class, 'district', 'id');
    }

    public function village_pdf() {
        return $this->belongsTo(Village::class, 'village', 'id');
    }

    public function profesi_pdf() {
        return $this->belongsTo(Profesi::class, 'profesi', 'id_profesi');
    }

    public function insentifBulanan() {
        return $this->hasMany(InsentifBulanan::class, 'no_induk', 'no_induk');
    }

    public function honorBulanan() {
        return $this->hasMany(HonorBulanan::class, 'no_induk', 'no_induk');
    }

    public function tunjanganPegawai() {
        return $this->hasMany(TunjanganPegawai::class, 'no_induk', 'no_induk');
    }

    public function thrTahunan() {
        return $this->hasMany(ThrTahunan::class, 'no_induk', 'no_induk');
    }

    public function bidang() {
        return $this->belongsTo(Bidang::class, 'id_bidang', 'id_bidang');
    }

    public function getRouteKeyName() {
        return 'no_induk';
    }

    public function statusPegawaiForFilament() {
        return $this->belongsTo(StatusPegawai::class, 'status_pegawai', 'id_status_pegawai');
    }

    public function provinceForFilament() {
        return $this->belongsTo(Province::class, 'province', 'id');
    }

    public function profesiForFilament() {
        return $this->belongsTo(Profesi::class, 'profesi', 'id_profesi');
    }

    public static function getAllowedFields(): array {
        return [
            'no_induk', 'nik', 'nama_lengkap', 'jk', 'kab_lahir', 'tgl_lahir', 'alamat', 'telepon', 'email', 'id_jabatan', 'id_ruangan', 'status_pegawai', 'profesi', 'id_jenjang_pendidikan',
        ];
    }

    public static function getAllowedIncludes(): array {
        return [
            'jabatan_pdf',
            'ruangan_pdf',
            'status_pegawai_pdf',
            'profesi_pdf',
            'jenjangPendidikan_pdf',
        ];
    }

    public static function getAllowedFilters(): array {
        return [
            'nama_lengkap',
            AllowedFilter::exact('no_induk'),
            AllowedFilter::exact('id_jabatan'),
            AllowedFilter::exact('id_ruangan'),
        ];
    }

    public static function getAllowedSorts(): array {
        return ['no_induk', 'nama_lengkap', 'created_at'];
    }

    public function dinilaiOleh(): HasMany {
        return $this->hasMany(PemetaanPenilai::class, 'pegawai_no_induk', 'no_induk');
    }

    public function menilaiPegawai(): HasMany {
        return $this->hasMany(PemetaanPenilai::class, 'penilai_no_induk', 'no_induk');
    }

}
