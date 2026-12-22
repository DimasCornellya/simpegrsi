# Status Migrasi SIMPEG

## Tujuan
Migrasi bertahap dari Laravel 12 dan Filament 3 ke Laravel stabil terbaru dengan UI Inertia React. Pertahankan aturan bisnis, permission Shield, validasi, relasi, keamanan dan perbaiki alur UI yang buruk saat migrasi.

## Status

- Migrasi belum selesai. Laravel 12 dan Filament 3 masih aktif.
- Inertia CRUD tersedia untuk Agama, dua belas lookup master (termasuk Tunjangan, Jenis Honor, Potongan, Jenis Potongan Honor, Potongan Insentif), Dokumen Kepegawaian, Sasaran Kinerja, Pemetaan Penilai, Gaji Pokok, Tunjangan Pegawai, Potongan Pegawai, Potongan Honor Pegawai, Potongan Insentif Pegawai dan Pegawai.
- Tiga layar potongan per pegawai memakai satu basis `EmployeeDeductionController` plus satu halaman `DeductionPegawai/Index`; konfigurasi per modul (model, kolom nominal, relasi opsi, permission) ada di subclass `PotonganPegawaiController`, `PotonganHonorPegawaiController`, `PotonganInsentifPegawaiController`.
- Proses gaji bulanan pindah ke Inertia (`ProsesGaji/Index`) dengan kalkulasi diekstrak ke `App\Services\GajiDraftCalculator` (draf + simpan dalam satu transaksi); nilai selalu dihitung ulang di server saat menyimpan.
- Proses finalisasi honor dan insentif pindah ke Inertia (`ProsesHonor/Index`, `ProsesInsentif/Index`) dengan logika di `App\Services\HonorFinalizationService` dan `App\Services\InsentifFinalizationService`; pratinjau draf per bulan/tahun lalu finalisasi dalam satu transaksi.
- Sinkronisasi presensi (`SinkronisasiPresensi/Index`), riwayat penilaian pegawai (`PenilaianSaya/Index`), verifikasi penilaian (`VerifikasiPenilaian/Index`), riwayat self-service gaji/honor/insentif/THR, dashboard (`Dashboard/Index`) dan Data Diri (`DataDiri/Index`) sudah pindah ke Inertia.
- Temuan bug lama: `total_honor` ditulis ke `gaji_bulanan` padahal kolomnya tidak ada dan tidak ada di `$fillable`.
- Manajemen pengguna, peran (dengan pemilih permission), dan pengaturan aplikasi sudah pindah ke Inertia (`User/Index`, `Role/Index`, `Setting/Edit`).
- THR tahunan, honor bulanan, dan insentif bulanan sudah punya layar Inertia (`Thr/Index`, `HonorBulanan/Index`, `InsentifBulanan/Index`); status/netto hanya diubah proses payroll, bukan dari form.
- Potongan PPh 21 punya layar Inertia sendiri (`Pph21BulananController` + `Pph21/Index`) dengan filter pegawai dan bulan.
- Lookup master dengan nominal (Potongan, Jenis Potongan Honor) memakai `LookupController` yang sama lewat kunci konfigurasi `amount`; penghapusan Potongan diblokir (409) bila masih dipakai Potongan Pegawai.
- Pegawai: daftar/pencarian/filter, CRUD, enam relasi add/delete, ekspor Excel. Edit relasi dan download berkas relasi belum dipindahkan.
### 32 Filament Resources aktif

- **Master data:** `AgamaResource`, `BidangResource`, `DokumenKepegawaianResource`, `JabatanResource`, `JenjangPendidikanResource`, `KategoriBerkasResource`, `PegawaiResource`, `PemetaanPenilaiResource`, `ProfesiResource`, `RuanganResource`, `SasaranKinerjaResource`, `StatusPegawaiResource`.
- **Penggajian:** `GajiBulananResource`, `GajiPokokResource`, `TunjanganResource`, `TunjanganPegawaiResource`, `PotonganResource`, `PotonganPegawaiResource`, `Pph21BulananResource`, `ThrTahunanResource`.
- **Honor:** `HonorBulananResource`, `JenisHonorResource`, `JenisPotonganHonorResource`, `PotonganHonorPegawaiResource`, `SlipHonorResource`.
- **Insentif:** `InsentifBulananResource`, `PotonganInsentifResource`, `PotonganInsentifPegawaiResource`, `SlipInsentifResource`.
- **Administrasi dan kinerja:** `UserResource`, `RoleResource`, `PenilaianKinerjaResource`.

### 14 Filament Pages aktif

- **Akses dan dashboard:** `Login`, `Dashboard`, `ManageSetting`, `DataDiriPegawai`.
- **Riwayat pegawai:** `GajiPegawai`, `HonorPegawai`, `InsentifPegawai`, `ThrPegawai`.
- **Proses payroll:** `ProsesGajiBulanan`, `ProsesFinalisasiHonor`, `ProsesFinalisasiInsentif`, `SinkronisasiPresensi`.
- **Penilaian:** `PenilaianSaya`, `VerifikasiPenilaian`.

Daftar diverifikasi dari `app/Filament/Resources/*Resource.php` dan `app/Filament/Pages/*.php`. Inertia belum mencapai parity penuh pada item-item ini. Filament tidak aman dihapus sebelum seluruh fungsi dan akses penggantinya selesai diuji.

## Verifikasi terakhir

- Tes Pegawai/Lookup: `php artisan test tests/Feature/PegawaiRelationInertiaTest.php tests/Feature/PegawaiExportInertiaTest.php tests/Feature/LookupInertiaTest.php` — 15 tes, 74 assertions lulus.
- Tes Gaji Pokok: `php artisan test tests/Feature/GajiPokokInertiaTest.php --compact` — 2 tes, 24 assertions lulus.
- Tes Tunjangan: `php artisan test tests/Feature/TunjanganInertiaTest.php --compact` — 3 tes, 60 assertions lulus.
- Tes Potongan: `php artisan test tests/Feature/PotonganInertiaTest.php --compact` — 4 tes, 93 assertions lulus.
- Tes seluruh fitur: `php artisan test tests/Feature --compact` — 38 tes, 346 assertions lulus.
- Tes PPh 21: `php artisan test tests/Feature/Pph21InertiaTest.php --compact` — 2 tes, 54 assertions lulus.
- Tes seluruh suite: `php artisan test --compact` — 95 tes, 851 assertions lulus (unit + feature, memakai SQLite in-memory dari `phpunit.xml`).
- Tes potongan honor dan insentif: `php artisan test tests/Feature/DeductionHonorInsentifInertiaTest.php --compact` — 4 tes, 103 assertions lulus.
- Tes proses & finalisasi honor/insentif: `php artisan test tests/Feature/ProsesHonorInsentifInertiaTest.php --compact` — 3 tes, 41 assertions lulus.
- Perbaikan suite: model yang mengimpor `HasFactory` tetapi tidak memakainya kini memakai trait tersebut (Agama, Bidang, Dokumen Kepegawaian, Gaji Pokok, Item Sasaran Kinerja, Jabatan, Jenis Honor, Jenjang Pendidikan, Kategori Berkas, Master Sasaran Kinerja, Pemetaan Penilai, Penilaian Kinerja, Potongan, Potongan Pegawai, PPh21 Bulanan, Profesi, Ruangan, Status Pegawai, Tunjangan, Tunjangan Pegawai); `tests/Pest.php` kini memasang `Tests\TestCase` untuk direktori `Unit` dan `tests/Unit/FactorySmokeTest.php` memakai `uses(RefreshDatabase::class)` di level file.
- `npm run build` dan `git diff --check` lulus.
- PHP/Pest memberi deprecation dari dependency/PHP 8.5.
- Full suite kini hijau setelah trait `HasFactory` dipasang dan `RefreshDatabase` dipindah ke level file pada `tests/Unit/FactorySmokeTest.php`.
- Tes Penilaian: `php artisan test tests/Feature/PenilaianInertiaTest.php --compact` — 5 tes, 39 assertions lulus.
- Tes Dashboard/Data Diri: `php artisan test tests/Feature/DashboardDataDiriInertiaTest.php --compact` — 6 tes, 63 assertions lulus.
- Commit terakhir: `b50a8c8 feat(migration): Add dashboard and personal data pages`.

## Batasan

- Finalisasi payroll adalah alur berisiko: perlu tes formula, idempotensi updateOrCreate, transaksi/rollback, dan replacement detail sebelum migrasi.
- Masih belum dipindahkan/parity: widget dashboard berupa tabel polos (tanpa grafik Chart.js), halaman edit relasi Pegawai, dan 32 Filament Resource belum punya padanan penuh.
- Working tree berisi perubahan terdahulu yang belum di-commit. Jangan sertakan dalam commit tanpa inspeksi terpisah.
