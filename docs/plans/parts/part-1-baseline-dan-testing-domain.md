---
title: Part 1 — Baseline, Factories & Testing Domain
project: simpegrsi
updated: 2026-12-22
status: Sebagian selesai; Task 1.1–1.3 belum lulus verifikasi, Task 1.4 memiliki implementasi dan test
---

# Part 1 — Baseline, Factories & Testing Domain

**Tujuan:** Memperbaiki kondisi baseline test & frontend build, menyediakan `Factory` untuk model-model inti, mengunci logika bisnis kalkulasi finansial/penilaian dengan **Unit Test** sebelum menyentuh kode upgrade, serta menutup celah otorisasi pada route PDF.

**Prasyarat:** Tidak ada (mulai dari kondisi repo saat ini di Laravel 12).

---

## Task 1.1 — Perbaikan Baseline Test & Frontend Build

**Status:** Belum lulus verifikasi. Test root/phpunit config telah diperbarui, tetapi sebelumnya terhalang `AdminPanelProvider` yang membaca settings DB sebelum test override; `npm ci` dan `npm run build` belum tercatat hasilnya. Jalankan ulang suite/build dan catat hasil aktual.

- **File Referensi:**
  - `tests/Feature/ExampleTest.php`
  - `tests/Pest.php`
  - `phpunit.xml`
  - `routes/web.php`
  - `package.json`, `package-lock.json`
- **Cara Kerja:**
  - `GET /` saat ini melakukan redirect `302` ke halaman login, bukan `200`.
  - `npm run build` sebelumnya gagal karena `rollup/dist/native` hilang di `node_modules`.
- **Test (Tulis Dulu / Perbaiki):**
  - Perbarui `tests/Feature/ExampleTest.php` agar menguji `GET /` mengembalikan status `302` dan redirect ke route login.
  - Pastikan `RefreshDatabase` atau konfigurasi DB testing di `phpunit.xml` (misal SQLite `:memory:` atau DB testing terisolasi) berjalan konsisten tanpa menyentuh database lokal utama.
- **Implementasi:**
  1. Perbarui `tests/Feature/ExampleTest.php`.
  2. Jalankan `npm ci` untuk memulihkan `node_modules` dari `package-lock.json` dan verifikasi `npm run build`.
- **Verifikasi:**
  - `php artisan test` lulus.
  - `npm run build` sukses tanpa error.

---

## Task 1.2 — Pembuatan Model Factories Inti

**Status:** Factory telah ditambahkan untuk model inti; belum lulus verifikasi. `php artisan test --filter=FactorySmokeTest` gagal: `Call to a member function connection() on null` pada `Illuminate\\Database\\Eloquent\\Model.php:1962`, karena tes unit belum boot aplikasi Laravel. Factory bukan selesai sampai test dijalankan dengan test case Laravel dan DB testing terisolasi, lalu semua factory lolos.

- **File Referensi:**
  - `database/factories/UserFactory.php`
  - `database/migrations/` (skema tabel pegawai, master data, gaji, honor, insentif, THR, penilaian)
  - `app/Models/Pegawai.php`, `GajiPokok.php`, `Tunjangan.php`, `Potongan.php`, `GajiBulanan.php`, `HonorBulanan.php`, `SlipHonor.php`, `InsentifBulanan.php`, `ThrTahunan.php`, `PenilaianKinerja.php`
- **Cara Kerja:**
  - Saat ini hanya `UserFactory.php` yang ada. Tanpa factory, menulis Unit & Feature Test menjadi lambat dan rapuh.
- **Test (Tulis Dulu):**
  - Buat `tests/Unit/FactorySmokeTest.php` yang memverifikasi seluruh factory utama bisa membuat record valid dengan relasinya (`Pegawai::factory()->create()`, `GajiBulanan::factory()->create()`, dst.).
- **Implementasi:**
  - Buat Factory minimal untuk:
    - Master: `AgamaFactory`, `BidangFactory`, `JabatanFactory`, `JenjangPendidikanFactory`, `ProfesiFactory`, `RuanganFactory`, `StatusPegawaiFactory`, `KategoriBerkasFactory`.
    - Kepegawaian: `PegawaiFactory` (memperhatikan primary key string `no_induk`), `DokumenKepegawaianFactory`.
    - Penggajian/Honor/Insentif/THR: `GajiPokokFactory`, `TunjanganFactory`, `TunjanganPegawaiFactory`, `PotonganFactory`, `PotonganPegawaiFactory`, `GajiBulananFactory`, `JenisHonorFactory`, `HonorBulananFactory`, `SlipHonorFactory`, `InsentifBulananFactory`, `Pph21BulananFactory`, `ThrTahunanFactory`.
    - Penilaian: `MasterSasaranKinerjaFactory`, `ItemSasaranKinerjaFactory`, `PemetaanPenilaiFactory`, `PenilaianKinerjaFactory`.
- **Verifikasi:**
  - `php artisan test --filter=FactorySmokeTest` lulus.

---

## Task 1.3 — Audit & Unit Test Kalkulasi Penggajian, Honor, Insentif, THR & Penilaian

**Status:** Belum selesai. Beberapa test aritmetika dibuat, tetapi belum terbukti memanggil seluruh aturan bisnis aktual. Payroll test memakai subclass yang menimpa getter, sehingga hanya memverifikasi `hitungSisaGaji()` (termasuk nilai negatif), bukan formula payroll keseluruhan. Audit rumus dan test semua jalur masih diperlukan; jangan menyatakan task selesai sebelum rumus aktual di model/Page diuji tanpa mengarang formula.

- **File Referensi (Pelajari Dulu):**
  - `app/Models/GajiBulanan.php` (`getGajiPokok`, `hitungTotalPotongan`, `hitungSisaGaji`, relasi tunjangan/potongan)
  - `app/Filament/Pages/ProsesGajiBulanan.php`
  - `app/Filament/Pages/ProsesFinalisasiHonor.php`
  - `app/Filament/Pages/ProsesFinalisasiInsentif.php`
  - `app/Models/InsentifBulanan.php`, `HonorBulanan.php`, `SlipHonor.php`, `ThrTahunan.php`
  - `app/Models/PenilaianKinerja.php` & `app/Filament/Resources/PenilaianKinerjaResource.php`
- **Cara Kerja:**
  - Dokumentasikan rumus aktual di masing-masing model/page (gaji pokok + tunjangan - potongan - keterlambatan - PPh21; perhitungan honor & potongan honor; perhitungan insentif & PPh21; perhitungan skor akhir penilaian).
- **Unit Test (Tulis Dulu - RED → GREEN):**
  - `tests/Unit/PayrollCalculationTest.php`: uji perhitungan gaji pokok, tunjangan, total potongan, sisa gaji, kasus potongan > gaji, dan nilai 0.
  - `tests/Unit/HonorCalculationTest.php`: uji kalkulasi honor per jenis honor, potongan honor, dan total bersih slip honor.
  - `tests/Unit/InsentifAndThrCalculationTest.php`: uji kalkulasi insentif, potongan insentif, PPh21, dan nominal THR.
  - `tests/Unit/PenilaianKinerjaCalculationTest.php`: uji akumulasi bobot/skor detail menjadi `total_skor_akhir`.
- **Implementasi:**
  - Jika ada logika kalkulasi yang masih terjebak di dalam class Filament Page (`ProsesGajiBulanan`, `ProsesFinalisasiHonor`, `ProsesFinalisasiInsentif`), ekstrak menjadi method murni di `Service` atau `Model` tanpa mengubah rumus bisnisnya, lalu pastikan seluruh Unit Test lulus.
- **Verifikasi:**
  - `php artisan test tests/Unit` lulus 100%.

---

## Task 1.4 — Pengamanan Route PDF & Pembersihan Placeholder Policy

**Status implementasi:** Auth ditambahkan ke enam route PDF; controller membatasi record ke pemilik/pegawai terkait atau permission `view_*` yang telah ada. Placeholder policy tidak diubah: konvensi tepat force-delete/restore/replicate keys tidak ditemukan.

- **File Referensi:**
  - `routes/web.php`
  - `app/Http/Controllers/PegawaiPDFController.php`
  - `app/Http/Controllers/SlipGajiController.php`
  - `app/Http/Controllers/SlipInsentifController.php`
  - `app/Http/Controllers/SlipHonorController.php`
  - `app/Http/Controllers/SlipThrController.php`
  - `app/Http/Controllers/PenilaianKinerjaController.php`
  - `app/Policies/*.php` (termasuk `PegawaiPolicy.php` yang masih memiliki placeholder `'{{ ForceDelete }}'`)
- **Cara Kerja:**
  - Saat ini 5 route PDF/slip belum memiliki middleware `auth` dan belum mengecek ownership / policy di controller (siapa saja yang menebak ID bisa mengunduh slip gaji pegawai lain).
- **Feature Test (Tulis Dulu - RED):**
  - Buat `tests/Feature/PdfAuthorizationTest.php`:
    - Guest mengakses `/slip-gaji/{id}/cetak`, `/slip-honor/{id}/cetak`, `/slip-insentif/{id}/cetak`, `/slip-thr/{id}/cetak`, `/pegawais/{id}/export-pdf`, `/penilaian/{id}/print` → harus redirect `302` ke login.
    - User biasa mengakses slip/PDF milik pegawai lain tanpa izin admin/bendahara → harus `403`.
    - Pemilik slip (`user->no_induk === record->no_induk`) atau user dengan permission terkait → harus `200` dengan `Content-Type: application/pdf`.
- **Implementasi:**
  1. Tambahkan middleware `auth` pada seluruh 6 route PDF di `routes/web.php`.
  2. Terapkan otorisasi (`Gate::authorize` / policy / ownership check) di ke-6 PDF controller.
  3. Bersihkan placeholder `'{{ ForceDelete }}'`, `'{{ Restore }}'`, `'{{ Replicate }}'` di `app/Policies/*.php` menjadi permission name yang valid sesuai konvensi `spatie/laravel-permission`.
- **Verifikasi:**
  - `php artisan test --filter=PdfAuthorizationTest` lulus.
  - `./vendor/bin/pint --test` lulus.
