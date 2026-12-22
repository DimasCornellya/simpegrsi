---
title: Roadmap Migrasi SIMPEG
project: simpegrsi
updated: 2026-12-22
---

# Roadmap Migrasi SIMPEG: Laravel 13 & Inertia.js + React

## Status Aktual (22 Desember 2026)

Ini adalah roadmap migrasi, bukan bukti bahwa aplikasi sudah termigrasi. Saat ini `composer.json` masih memakai Laravel `^12.0` dan paket Filament 3; `app/Filament/` tetap ada. Jadi belum ada cutover ke Inertia/React dan Filament belum dapat dihapus dengan aman. Hapus Filament hanya di Part 7 sesudah seluruh menu/fungsi pengganti selesai dan parity test, suite test, Pint, serta build lulus.

## Target Arsitektur

- **Backend:** PHP `^8.3` (lokal terdeteksi `8.5.0`, Sail `8.4`), **Laravel `^13.0`**, **Pest `^4.0`**.
- **Frontend:** **Inertia.js v2** (`inertiajs/inertia-laravel` + `@inertiajs/react`), **React 18/19**, **Tailwind CSS**, **Vite**.
- **UI Lama:** **Filament 3** dan seluruh pluginnya dihapus dan digantikan secara terstruktur.

## Prinsip Kerja (Senior Engineering & TDD)

1. **Test-First (TDD) pada Setiap Task:**
   - Pelajari implementasi lama (Filament Resource/Page, Model, Policy, Controller) untuk memahami aturan bisnis.
   - Tulis **Unit Test** (untuk kalkulasi murni/service/aturan bisnis) dan **Feature Test** (untuk HTTP, otorisasi policy, validasi, transaksi DB, dan props Inertia) hingga berstatus **RED**.
   - Implementasikan kode seminimal dan sebersih mungkin hingga tes berstatus **GREEN**.
   - Pastikan tidak ada regresi dengan menjalankan suite tes dan build produksi.
2. **Keamanan & Otorisasi Server-Side:**
   - Semua endpoint Inertia, aksi mutasi, download file, dan cetak PDF wajib memeriksa autentikasi dan otorisasi (`Policy` / `Gate` / Spatie Permission) di server.
   - Ditemukan celah pada baseline: beberapa route cetak PDF/slip di `routes/web.php` belum dilindungi middleware `auth` maupun `Policy`. Ini wajib ditutup di Part 1.
3. **Integritas Data Finansial:**
   - Proses finalisasi Gaji, Honor, Insentif, dan THR wajib dibungkus `DB::transaction()` dengan validasi anti-duplikasi periode dan uji rollback.
4. **Kebersihan Dependensi:**
   - Paket yang menghambat Laravel 13 atau terikat erat ke Filament diganti dengan paket standar Laravel atau implementasi native yang ringan dan mudah dirawat.

## Peta 7 Part Migrasi

1. **Part 1 — Baseline, Testing Domain & Pengamanan Route**
   Memperbaiki baseline tes dan Vite/Rollup, menyiapkan `Factory` untuk model inti, menulis Unit Test kalkulasi payroll/honor/insentif/penilaian, serta menutup celah auth/policy pada route PDF.
2. **Part 2 — Penghapusan Filament, Penggantian Paket & Upgrade Laravel 13**
   Memindahkan logika bisnis/API yang masih menempel di `app/Filament/` ke `app/Services/` dan `app/Http/Controllers/Api/`, menghapus paket Filament, memperbarui dependensi non-Filament, dan menaikkan framework ke Laravel 13 + Pest 4.
3. **Part 3 — Fondasi Inertia.js + React, Auth & Dashboard**
   Menyiapkan shell Inertia + React + Tailwind, middleware shared props (`auth.user`, `permissions`, `settings`, `flash`), halaman Auth (Login, Register, Reset Password, 2FA, Google SSO, Profile), serta Dashboard dan 12 Widgets.
4. **Part 4 — Modul Master Data, Master Gaji & User Management**
   Memigrasikan pengelolaan Users, Roles & Permissions (Spatie), Pengaturan Aplikasi (`KaidoSetting`), Impersonate, 11 menu Master Data, dan 6 menu Master Gaji.
5. **Part 5 — Modul Kepegawaian & Dokumen**
   Memigrasikan CRUD Pegawai beserta 6 relasi riwayat (Berkas, Pendidikan, Diklat, Pernikahan, Anak, SK Kenaikan), halaman Data Diri mandiri, Dokumen Kepegawaian, Export Excel/PDF Pegawai.
6. **Part 6 — Modul Penggajian, Honor, Insentif, THR & Potongan**
   Memigrasikan Sinkronisasi Presensi, Proses Finalisasi Gaji/Honor/Insentif (draft, edit inline, export draft, finalisasi), Tunjangan, Potongan, PPh21, THR Tahunan, Slip PDF, dan halaman Riwayat Saya untuk pegawai.
7. **Part 7 — Penilaian Kinerja, API Parity & Cutover Final**
   Memigrasikan Penilaian Kinerja, Verifikasi Penilaian, Penilaian Saya, memastikan parity REST API Sanctum & OpenAPI (Scramble), membersihkan sisa file/config Filament, dan menjalankan verifikasi E2E penuh.
