---
title: Part 2 — Hapus Filament & Upgrade ke Laravel 13
project: simpegrsi
updated: 2026-12-22
status: Menunggu Part 1
---

# Part 2 — Penghapusan Filament, Penggantian Dependensi & Upgrade Laravel 13

**Tujuan:** Memisahkan dan memindahkan logika bisnis/API yang masih berada di dalam `app/Filament/`, menghapus Filament 3 beserta seluruh pluginnya, mengganti paket blocker, serta meng-upgrade aplikasi ke **Laravel 13** dan **Pest 4**.

**Prasyarat:** Part 1 selesai (Unit Test domain dan Factory sudah hijau).

---

## Task 2.1 — Ekstraksi Logika Bisnis dari `app/Filament/` ke `app/Services/`

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Pages/ProsesGajiBulanan.php`
  - `app/Filament/Pages/ProsesFinalisasiHonor.php`
  - `app/Filament/Pages/ProsesFinalisasiInsentif.php`
  - `app/Filament/Pages/SinkronisasiPresensi.php`
  - `app/Filament/Imports/HonorBulananImport.php`, `InsentifBulananImport.php`, `Pph21BulananImport.php`
  - `app/Filament/Resources/ThrTahunanResource/Pages/ListThrTahunans.php` (logika import THR)
  - `app/Filament/Exports/PegawaiExporter.php`, `UserExporter.php`
- **Cara Kerja:**
  - Sebelum `app/Filament/` dihapus, seluruh logika generate draft, finalisasi (dengan `DB::transaction()`), sinkronisasi presensi, serta logika import/export harus dipindahkan ke `app/Services/` (misal: `GajiFinalizationService`, `HonorFinalizationService`, `InsentifFinalizationService`, `PresensiSyncService`) dan `app/Imports/` / `app/Exports/` standar Laravel (tanpa `Filament\Actions\Imports` / `Filament\Actions\Exports`).
- **Unit & Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Services/GajiFinalizationServiceTest.php`: uji generate draft, deteksi periode duplikat, finalisasi transaksi, dan rollback jika terjadi exception di tengah loop.
  - `tests/Feature/Services/HonorFinalizationServiceTest.php`: uji generate draft honor, finalisasi ke `SlipHonor` + `DetailSlipHonor` + `RiwayatPotonganHonor`, dan rollback.
  - `tests/Feature/Services/InsentifFinalizationServiceTest.php`: uji generate draft insentif, finalisasi, dan rollback.
  - `tests/Feature/Services/PresensiSyncServiceTest.php`: mock `Http::fake()` API presensi, uji sukses sinkronisasi dan handling error HTTP 500/timeout.
- **Implementasi:**
  - Buat service class di `app/Services/` dan pindahkan class Import/Export agar independen dari Filament.
- **Verifikasi:**
  - `php artisan test tests/Feature/Services` lulus.

---

## Task 2.2 — Penggantian `rupadana/filament-api-service` ke Controller API Standar

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Resources/PegawaiResource/Api/*` (`PaginationHandler` & `DetailHandler` aktif)
  - `app/Filament/Resources/GajiBulananResource/Api/*` (`DetailHandler` aktif)
  - `app/Filament/Resources/InsentifBulananResource/Api/*` (`DetailHandler` aktif)
  - `app/Filament/Resources/SlipHonorResource/Api/*` (`DetailHandler` aktif)
  - `app/Models/Pegawai.php`, `GajiBulanan.php`, `InsentifBulanan.php`, `SlipHonor.php` (implements `HasAllowedFields/Filters/Sorts/Includes`)
  - `app/Http/Controllers/Api/AuthController.php`, `routes/api.php`, `config/api-service.php`
- **Cara Kerja:**
  - Hanya endpoint `GET` (Detail, dan Pagination untuk Pegawai) yang aktif di 4 ApiService. Semua operasi tulis (`Create/Update/Delete`) di-comment.
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Api/ApiEndpointsParityTest.php`:
    - Uji `POST /api/login`, `POST /api/logout`, `GET /api/user` (`auth:sanctum`).
    - Uji akses tanpa token (`401`), dengan token tanpa permission (`403`), dan dengan token berizin (`200` dengan struktur JSON/pagination/filter `spatie/laravel-query-builder` yang sama).
- **Implementasi:**
  1. Buat Controller API di `app/Http/Controllers/Api/{PegawaiApiController,GajiBulananApiController,InsentifBulananApiController,SlipHonorApiController}.php` menggunakan `Spatie\QueryBuilder\QueryBuilder` dan `JsonResource`.
  2. Daftarkan route di `routes/api.php` dengan middleware `auth:sanctum` dan pengecekan permission/policy.
  3. Hapus interface/import `Rupadana\ApiService\Contracts\*` dari 4 Model dan bersihkan `app/Policies/TokenPolicy.php`.
- **Verifikasi:**
  - `php artisan test --filter=ApiEndpointsParityTest` lulus.

---

## Task 2.3 — Lepas Ketergantungan Filament di Model, Provider, Config & Routes

- **File Referensi:**
  - `app/Models/User.php` (`FilamentUser`, `HasAvatar`, `TwoFactorAuthenticatable` dari `filament-breezy`)
  - `app/Settings/KaidoSetting.php` (import `HasPageShield` yang tidak terpakai)
  - `app/Providers/AppServiceProvider.php` (`FilamentView::registerRenderHook`, dan bug `'discord'` pada `SocialiteWasCalled`)
  - `bootstrap/providers.php` (`AdminPanelProvider`)
  - `routes/web.php` (redirect `/` dan `/login` ke `filament.admin.auth.login`)
- **Test (Tulis Dulu - RED):**
  - `tests/Feature/BootAndRoutesTest.php`: uji aplikasi boot tanpa `AdminPanelProvider`, `User` model dapat instantiate & cek `hasRole`/`can`, serta route web dasar tidak crash.
- **Implementasi:**
  1. Hapus `FilamentUser`, `HasAvatar`, `TwoFactorAuthenticatable` (Breezy) dari `app/Models/User.php` (siapkan untuk `Laravel\Fortify\TwoFactorAuthenticatable` atau trait 2FA di Part 3).
  2. Hapus `FilamentView::registerRenderHook` dari `AppServiceProvider.php` dan perbaiki event Socialite `'discord'` → `'google'` (atau gunakan driver Google standar).
  3. Hapus `AdminPanelProvider` dari `bootstrap/providers.php`, hapus `app/Providers/Filament/`, `app/Filament/`, dan config plugin Filament (`config/filament-shield.php`, `config/filament-socialite.php`, `config/filament-log-manager.php`, `config/themes.php`, `config/api-service.php`).
  4. Arahkan sementara `/` dan `/login` di `routes/web.php` ke route login baru (placeholder view/Inertia di Part 3).
- **Verifikasi:**
  - `php artisan route:list` dan `php artisan test` tidak ada error class-not-found Filament.

---

## Task 2.4 — Hapus Paket Filament dari `composer.json` & Upgrade ke Laravel 13 + Pest 4

- **File Referensi:**
  - `composer.json`, `composer.lock`
  - `docs/migration/laravel13-compatibility.md`
  - `bootstrap/app.php`, `config/*.php`
- **Cara Kerja:**
  - Hapus 12 paket Filament/plugin dari `composer.json`.
  - Naikkan `php: ^8.3`, `laravel/framework: ^13.0`, `laravel/tinker: ^3.0`, `pestphp/pest: ^4.0`, `pestphp/pest-plugin-laravel: ^4.0`.
  - Tambahkan `inertiajs/inertia-laravel: ^2.0` (dan `laravel/fortify` jika dipakai untuk 2FA).
  - Tangani paket non-Filament yang konflik di L13: update `resend/resend-laravel` (atau ganti ke transport HTTP/SMTP standar jika versi L13 belum tersedia), update `dedoc/scramble`, serta cek `maatwebsite/excel` (jika blocker di L13/PHP 8.5, ganti ke `openspout/openspout` v5 atau `phpoffice/phpspreadsheet`).
- **Test (Tulis Dulu):**
  - Pastikan seluruh Unit Test Part 1 dan Feature Test Part 2.1–2.3 siap dijalankan ulang pasca-upgrade sebagai gate regresi.
- **Implementasi:**
  1. Perbarui `composer.json` (hapus script `@php artisan filament:upgrade` dari `post-autoload-dump` dan hapus command `shield:*` dari `setup`).
  2. Jalankan `composer update --with-all-dependencies --dry-run` untuk memastikan 0 konflik.
  3. Jalankan `composer update --with-all-dependencies`.
  4. Tinjau [Laravel 13 Upgrade Guide](https://laravel.com/docs/13.x/upgrade) untuk penyesuaian `config/*.php` atau `bootstrap/app.php` (misal session/cache/casting changes).
- **Verifikasi:**
  - `php artisan about` menampilkan Laravel `13.x`.
  - `composer validate --strict` lulus.
  - `php artisan test` (seluruh Unit & Feature Test) lulus 100% di Laravel 13 + Pest 4!
