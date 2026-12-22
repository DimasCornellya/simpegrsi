---
title: Part 6 — Modul Penggajian, Honor, Insentif, THR & Potongan
project: simpegrsi
updated: 2026-12-22
status: Menunggu Part 5
---

# Part 6 — Modul Penggajian, Honor, Insentif, THR & Potongan

**Tujuan:** Memigrasikan seluruh alur finansial SIMPEG (Sinkronisasi Presensi, Proses Finalisasi Gaji/Honor/Insentif, Tunjangan, Potongan, PPh21, THR, Slip PDF, dan halaman Riwayat Saya untuk pegawai) dengan jaminan integritas transaksi database.

**Prasyarat:** Part 5 selesai (Data Pegawai & Master Gaji sudah dimigrasikan, dan Service Layer dari Task 2.1 sudah siap).

---

## Task 6.1 — Sinkronisasi Presensi & Potongan Keterlambatan

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Pages/SinkronisasiPresensi.php`
  - `resources/views/filament/pages/sinkronisasi-presensi.blade.php`
  - `app/Services/PresensiService.php`
  - `app/Models/PotonganKeterlambatan.php`
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Payroll/SinkronisasiPresensiTest.php`:
    - Mock `PresensiService` / `Http::fake()` untuk rentang tanggal `start_date`–`end_date`.
    - Uji preview data presensi dan simpan/sinkronisasi ke `PotonganKeterlambatan` dalam `DB::transaction()`.
    - Uji error handling saat API eksternal timeout/500 (menampilkan pesan error, tidak merusak data lama).
    - Uji otorisasi (hanya role/permission berhak yang bisa akses).
- **Implementasi:**
  1. Buat `SinkronisasiPresensiController` (`index`, `fetch`, `sync`).
  2. Buat `resources/js/Pages/Payroll/SinkronisasiPresensi.tsx`.
- **Verifikasi:**
  - `php artisan test --filter=SinkronisasiPresensiTest` lulus.

---

## Task 6.2 — Modul Gaji Bulanan, Proses Finalisasi Gaji & Tunjangan Pegawai

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Resources/GajiBulananResource.php` (modal `detail-gaji`, cetak slip, hapus)
  - `app/Filament/Pages/ProsesGajiBulanan.php` (generate draft, edit inline, clear draft, finalisasi, export `GajiDraftExport`)
  - `app/Filament/Resources/TunjanganPegawaiResource.php`
  - `app/Filament/Pages/GajiPegawai.php` (Riwayat Gaji Saya)
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Payroll/GajiBulananTest.php`:
    - CRUD `TunjanganPegawai`.
    - Alur `ProsesGajiBulanan`: generate draft periode → edit inline → export draft Excel → finalisasi (cek `GajiBulanan`, `DetailGajiPotongan`, `RiwayatTunjanganGaji` tersimpan atomik).
    - Tolak finalisasi ganda pada periode yang sama.
    - `GajiBulanan` index + filter (`pegawai`, `bulan`, `tahun`) + detail modal props + delete.
    - `GajiPegawai` (Riwayat Saya): hanya menampilkan gaji milik pegawai yang sedang login.
- **Implementasi:**
  1. Buat `GajiBulananController`, `ProsesGajiController`, `TunjanganPegawaiController`, `GajiSayaController`.
  2. Buat halaman React di `Pages/Payroll/{GajiBulanan,ProsesGaji,TunjanganPegawai,GajiSaya}.tsx` beserta modal detail gaji.
- **Verifikasi:**
  - `php artisan test --filter=GajiBulananTest` lulus.

---

## Task 6.3 — Modul Honor (`HonorBulanan`, `ProsesFinalisasiHonor`, `SlipHonor`, `HonorPegawai`)

- **File Referensi (Pelajari Dulu):**
  - `HonorBulananResource.php` (List, Create, filter, detail, import Excel `HonorBulananImport`, download template)
  - `ProsesFinalisasiHonor.php` (generate draft, edit inline, clear, finalisasi ke `SlipHonor`, export `HonorDraftExport`)
  - `SlipHonorResource.php` (list, detail, cetak slip, delete)
  - `HonorPegawai.php` (Riwayat Honor Saya)
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Payroll/HonorTest.php`:
    - CRUD/List `HonorBulanan` + import Excel valid & invalid rows.
    - `ProsesFinalisasiHonor`: generate draft → edit → export draft → finalisasi atomik ke `SlipHonor`, `DetailSlipHonor`, `RiwayatPotonganHonor`.
    - `SlipHonor`: list, filter, detail, cetak PDF, hapus.
    - `HonorPegawai`: hanya menampilkan slip honor milik pegawai login.
- **Implementasi:**
  1. Buat `HonorBulananController`, `ProsesHonorController`, `SlipHonorController` (web list/detail, berbeda dengan `SlipHonorPdfController`), `HonorSayaController`.
  2. Buat halaman React di `Pages/Honor/{HonorBulanan,ProsesHonor,SlipHonor,HonorSaya}.tsx`.
- **Verifikasi:**
  - `php artisan test --filter=HonorTest` lulus.

---

## Task 6.4 — Modul Insentif (`InsentifBulanan`, `ProsesFinalisasiInsentif`, `SlipInsentif`, `InsentifPegawai`)

- **File Referensi (Pelajari Dulu):**
  - `InsentifBulananResource.php` (CRUD, import `InsentifBulananImport`, download template)
  - `ProsesFinalisasiInsentif.php` (generate draft, edit inline, clear, finalisasi, export `InsentifDraftExport`)
  - `SlipInsentifResource.php` & `InsentifPegawai.php`
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Payroll/InsentifTest.php`:
    - CRUD & import Excel `InsentifBulanan`.
    - `ProsesFinalisasiInsentif`: generate draft → edit → export draft → finalisasi atomik beserta `RiwayatPotonganInsentif`.
    - `SlipInsentif` & `InsentifPegawai`: filter, detail, cetak slip PDF, isolasi data pegawai login.
- **Implementasi:**
  1. Buat Controller & halaman React di `Pages/Insentif/{InsentifBulanan,ProsesInsentif,SlipInsentif,InsentifSaya}.tsx`.
- **Verifikasi:**
  - `php artisan test --filter=InsentifTest` lulus.

---

## Task 6.5 — Modul Potongan (Gaji/Honor/Insentif), PPh 21 & THR Tahunan

- **File Referensi (Pelajari Dulu):**
  - `PotonganPegawaiResource.php`, `PotonganHonorPegawaiResource.php`, `PotonganInsentifPegawaiResource.php`
  - `Pph21BulananResource.php` (CRUD + download template + import `Pph21BulananImport`)
  - `ThrTahunanResource.php` (CRUD + download template + import Excel + modal detail + cetak slip THR)
  - `ThrPegawai.php` (Riwayat THR Saya)
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Payroll/PotonganPph21ThrTest.php`:
    - CRUD ke-3 jenis potongan pegawai + validasi & otorisasi.
    - CRUD & Import Excel `Pph21Bulanan`.
    - CRUD, Import Excel, detail modal, cetak slip PDF `ThrTahunan`, serta isolasi `ThrPegawai` milik user login.
- **Implementasi:**
  1. Buat Controller & FormRequest untuk Potongan Pegawai, Potongan Honor Pegawai, Potongan Insentif Pegawai, PPh 21 Bulanan, THR Tahunan, dan THR Saya.
  2. Buat halaman React di `Pages/Potongan/` dan `Pages/Thr/`.
- **Verifikasi:**
  - `php artisan test tests/Feature/Payroll` lulus 100%.
  - `npm run build` sukses.
