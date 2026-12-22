---
title: Dokumentasi SIMPEG
project: simpegrsi
updated: 2026-12-22
---

# Dokumentasi Migrasi SIMPEG

Dokumentasi ini menjadi panduan resmi dan blueprint eksekusi per-task untuk meng-upgrade aplikasi **SIMPEG RSI** ke **Laravel 13 (PHP 8.3+)** serta mengganti seluruh antarmuka **Filament 3** dengan **Inertia.js + React** menggunakan pendekatan **Test-Driven Development (TDD)**.

## Dokumen Utama

- [[STATUS-MIGRASI]] — Kondisi repository yang sudah diverifikasi dan urutan cutover Filament.

- [[roadmap-migrasi]] — Strategi besar, prinsip arsitektur, dan urutan 7 Part migrasi.
- [[migration/laravel13-compatibility]] — Audit dependensi Composer, daftar paket Filament yang dihapus, dan peta penggantinya di Laravel 13.
- [[migration/inventaris-migrasi]] — Inventaris lengkap 32 Resource, 14 Page, 12 Widget, RelationManager, API Service, Export/Import, dan PDF Controller.
- [[plans/2026-12-22-laravel13-inertia-react]] — Master Plan dan aturan kerja TDD wajib bagi setiap agent eksekutor.
- `../AGENTS.md` — Aturan kerja dan batasan proyek.

## Rincian Task Per Part (Siap Eksekusi)

Setiap Part dipecah menjadi task-task kecil lengkap dengan file referensi yang harus dipelajari, skenario Unit/Feature Test (tulis dulu sebelum kode), langkah implementasi, dan gate verifikasi:

1. [[plans/parts/part-1-baseline-dan-testing-domain]] — Perbaikan baseline test & build, pembuatan Factories, Unit Test kalkulasi finansial/penilaian, dan pengamanan route PDF.
2. [[plans/parts/part-2-upgrade-laravel-13-dan-hapus-filament]] — Penghapusan Filament + pluginnya, penggantian dependensi (API Service, Excel, Auth/2FA, SSO), dan upgrade ke Laravel 13 + Pest 4.
3. [[plans/parts/part-3-fondasi-inertia-react-dan-auth]] — Instalasi Inertia + React + Vite, layout admin, halaman Auth/2FA/SSO/Profile, dan Dashboard + 12 Widgets.
4. [[plans/parts/part-4-master-data-dan-user-management]] — Migrasi User Management (Users, Roles/Permissions, Settings, Impersonate), 11 Master Data, dan 6 Master Gaji.
5. [[plans/parts/part-5-modul-kepegawaian-dan-dokumen]] — Migrasi Pegawai CRUD + 6 relasi riwayat, Data Diri mandiri, Dokumen Kepegawaian, dan PDF Pegawai.
6. [[plans/parts/part-6-modul-penggajian-honor-insentif-thr]] — Migrasi Sinkronisasi Presensi, Proses Finalisasi Gaji/Honor/Insentif, Tunjangan, Potongan, PPh21, THR, dan Slip PDF.
7. [[plans/parts/part-7-penilaian-kinerja-api-dan-cutover]] — Migrasi Penilaian Kinerja & Verifikasi, Parity REST API Sanctum, penghapusan sisa view/config lama, dan verifikasi E2E final.

## Status Saat Ini

- **Target:** migrasi penuh ke Laravel 13 + Inertia.js/React, dengan seluruh menu aktif dan teruji sebelum Filament dihapus.
- **Implementasi saat ini:** migrasi belum selesai. `composer.json` masih memakai Laravel `^12.0` dan Filament 3; `app/Filament/` masih ada. `resources/js/` belum menjadi aplikasi Inertia.
- **Progress Part 1:** Task 1.4 telah diberi auth/otorisasi dan punya feature tests; Task 1.1 belum terverifikasi tuntas; Task 1.2–1.3 masih perlu verifikasi hasil factories/tests. Detail status wajib diperbarui pada dokumen Part 1.
- **Aturan cutover:** jangan menghapus Filament/provider/paket sampai semua pengganti Inertia berfungsi, akses/role teruji, build dan test lulus. Penghapusan Filament adalah langkah final setelah parity menu diterima, bukan klaim kondisi saat ini.
- **Eksekusi berikutnya:** selesaikan dan verifikasi Part 1, lalu ikuti Part 2–7 berurutan. Dokumen task mendeskripsikan pekerjaan yang harus dilakukan, bukan pekerjaan yang sudah selesai.
