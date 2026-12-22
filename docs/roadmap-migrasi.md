---
title: Roadmap Migrasi SIMPEG
project: simpegrsi
updated: 2026-12-22
---

# Roadmap Migrasi SIMPEG

## Target versi

Per 22 Desember 2026, target Laravel terbaru adalah **Laravel 13**, dirilis 17 Maret 2026. Laravel 13 membutuhkan PHP **8.3+**. Proyek saat ini memakai Laravel `^12.0`, PHP `^8.2`, dan Filament `^3.2` (lihat `composer.json`). Validasi ulang halaman rilis resmi sebelum mulai karena versi/framework dan kompatibilitas paket dapat berubah.

Sumber: [Laravel 13 Release Notes](https://laravel.com/docs/13.x/releases).

## Prinsip

- Upgrade Laravel dan migrasi UI adalah dua pekerjaan terpisah; upgrade backend dahulu, migrasi Filament ke Inertia + React setelah kondisi stabil.
- Pertahankan Filament sampai pengganti untuk alur/menu terkait teruji dan siap digunakan.
- Jaga aturan bisnis, data, URL, otorisasi, dan integrasi API. Jangan melakukan perubahan database destruktif.
- Setiap menu dinyatakan selesai setelah alur pengguna dan tindakan datanya benar-benar diuji, bukan hanya halaman tampil.

## Tahapan upgrade Laravel 12 → 13

1. **Inventarisasi dan baseline**
   - Catat versi PHP/Composer di semua lingkungan, ekstensi PHP, database, queue/cache/session, dan cara deploy.
   - Jalankan suite tes dan build frontend; simpan hasil baseline.
   - Inventarisasi semua paket Composer, khususnya paket Filament 3 dan plugin pihak ketiga. Catat versi terbaru yang mendukung Laravel 13/PHP 8.3.
2. **Siapkan runtime**
   - Naikkan PHP lokal, CI, Docker, staging, dan produksi ke versi 8.3+ yang didukung dependency.
   - Pastikan ekstensi PHP serta image/container dan konfigurasi worker cocok. Jangan lanjut sebelum semua lingkungan target konsisten.
3. **Upgrade dependency di branch khusus**
   - Baca panduan upgrade resmi Laravel 13 dan panduan upgrade paket masing-masing.
   - Ubah constraint Laravel dan paket yang perlu secara terarah; perbarui lockfile dengan Composer.
   - Jangan menjalankan `composer update` tanpa meninjau dampak versi dan lockfile.
   - Jika paket Filament 3 yang digunakan belum kompatibel, pertahankan versi Laravel 12 sampai ada rencana kompatibilitas yang terverifikasi; jangan memaksakan upgrade major.
4. **Perbaiki kompatibilitas**
   - Tinjau perubahan breaking dari Laravel 13 dan catatan tiap paket.
   - Jalankan tes dan perbaiki kompatibilitas aplikasi, konfigurasi, middleware, auth, queue, storage, mail, dan API seperlunya.
   - Pastikan migration lama masih aman; jangan menjalankan migrasi destruktif pada data produksi.
5. **Verifikasi staging**
   - Jalankan `php artisan test`, `npm run build`, pemeriksaan Pint, dan smoke test staging.
   - Uji login/logout, role/permission, seluruh menu penting, CRUD, ekspor/impor, unggah/unduh, payroll/honor/insentif, penilaian, PDF, serta API yang terdampak.
   - Uji backup dan prosedur rollback sebelum rilis.
6. **Rilis dan observasi**
   - Deploy dengan backup database dan artefak versi sebelumnya tersedia.
   - Jalankan smoke test pascadeploy dan pantau log/error/queue.
   - Jika ada kegagalan kritis, rollback aplikasi sesuai prosedur; jangan mencoba downgrade database secara spekulatif.

## Tahapan migrasi Filament 3 → Inertia + React

1. Buat inventaris per halaman/resource/widget/action dari `app/Filament/`, termasuk route, izin, validasi, relasi, filter, tabel, form, export/import, dan state.
2. Tentukan pola UI dan route Inertia/React yang konsisten. Gunakan komponen/dependensi yang sudah tersedia; tambah paket hanya jika dibutuhkan dan disetujui.
3. Migrasikan satu alur/menu dalam satu irisan vertikal: route/controller, otorisasi server, validasi, page React, dan tes.
4. Uji role yang berhak dan tidak berhak, validasi/error/loading/empty state, aksi CRUD, dan dampak database.
5. Jalankan alur lama dan baru berdampingan bila memungkinkan; pertahankan Filament sebagai fallback sampai penerimaan menu selesai.
6. Pindahkan traffic/menu setelah parity terverifikasi. Hapus kode Filament hanya setelah tidak ada route, permission, integration, atau pengguna yang bergantung padanya.

## Gate penerimaan per menu

- Route dan navigasi konsisten, termasuk URL lama/redirect bila perlu.
- Otorisasi dan validasi ditegakkan di server, bukan hanya disembunyikan di UI.
- Semua operasi dan aturan bisnis yang ada bekerja; error tidak menyebabkan data hilang/parsial.
- Loading, empty, success, dan error state tersedia; layout bisa dipakai pada ukuran layar relevan.
- Tes otomatis dan smoke test tercatat, termasuk skenario tanpa izin dan data batas.

## Belum diputuskan

- Versi PHP target tepat, setelah matriks kompatibilitas seluruh paket diketahui.
- Jadwal upgrade dan rilis.
- Strategi navigasi/parity serta urutan menu untuk migrasi Inertia.
- Paket Inertia/React dan versi frontend yang akan dipilih setelah audit dependency.
