---
title: Master Plan Migrasi Laravel 13 dan Inertia + React
project: simpegrsi
updated: 2026-12-22
status: Berjalan — Part 1 belum selesai; Filament masih aktif
---

# Master Plan Migrasi SIMPEG: Laravel 13 & Inertia.js + React

> **Dokumen ini adalah panduan eksekusi utama bagi agent/developer.**
> Strategi yang disetujui: **Hapus Filament 3 beserta pluginnya**, upgrade backend langsung ke **Laravel 13**, dan bangun ulang seluruh antarmuka menggunakan **Inertia.js + React** secara bertahap dengan disiplin **TDD (Test-Driven Development)**.

---

## Cara Menggunakan Plan Ini (Wajib Diikuti Setiap Agent)

Setiap pekerjaan dibagi menjadi **7 Part** di folder `docs/plans/parts/`. Setiap Part terdiri dari task-task kecil yang **harus dikerjakan berurutan** dengan siklus berikut:

1. **Pelajari (Study):** Baca file referensi lama (Filament Resource/Page, Model, Policy, Controller, Blade View) yang tercantum di task. Pahami seluruh aturan bisnis, validasi, relasi, dan hak aksesnya.
2. **Tulis Tes Dulu (RED):** Buat **Unit Test** (untuk logika bisnis/kalkulasi terisolasi) dan/atau **Feature Test** (untuk HTTP route, otorisasi policy, validasi input, transaksi DB, dan Inertia props) di `tests/`. Jalankan `php artisan test --filter=...` dan pastikan tes **gagal dengan alasan yang benar** (fitur belum ada).
3. **Implementasi (GREEN):** Tulis kode backend (Controller, FormRequest, Service, Policy) dan frontend (halaman/komponen React) seminimal dan sebersih mungkin tanpa over-engineering.
4. **Verifikasi (Verify):**
   - `php artisan test` (lulus tanpa skip/regresi)
   - `npm run build` (jika menyentuh frontend, pastikan build produksi sukses)
   - `./vendor/bin/pint --test` (pastikan formatting PHP rapi)
5. **Catat Progress:** Centang status task di dokumen Part terkait sebelum lanjut ke task berikutnya.

---

## Standar Arsitektur Target

- **Backend (Laravel 13 / PHP 8.3+):**
  - Gunakan **Controller + FormRequest + Service class** (untuk proses bisnis kompleks seperti finalisasi gaji/honor/insentif/presensi/import/export).
  - Gunakan **Policy** (`$this->authorize(...)` atau middleware `can:...`) di setiap endpoint; jangan pernah mengandalkan penyembunyian menu di React sebagai pengaman.
  - Gunakan `DB::transaction()` untuk seluruh operasi multi-record (finalisasi payroll/honor/insentif, import batch).
- **Frontend (Inertia.js v2 + React + TypeScript + Tailwind CSS):**
  - Struktur halaman: `resources/js/Pages/<Modul>/<NamaHalaman>.tsx`.
  - Komponen reusable: `resources/js/Components/` (DataTable, Pagination, Modal, FormField, Badge, ConfirmDialog, FlashAlert).
  - Layout: `resources/js/Layouts/AppLayout.tsx` dan `AuthLayout.tsx`.
  - Seluruh teks UI menggunakan **Bahasa Indonesia** yang konsisten.
- **Testing (Pest PHP):**
  - `tests/Unit/`: Kalkulasi gaji, tunjangan, potongan, honor, insentif, PPh21, THR, skor penilaian kinerja.
  - `tests/Feature/`: Auth, 2FA, SSO, RBAC/Policy (allowed vs forbidden vs guest), CRUD, validasi, transaksi & rollback, import/export, PDF headers, API Sanctum.

---

## Ringkasan Urutan Eksekusi (7 Part)

| Part | Judul | Fokus Utama | Dokumen Detail |
| :---: | :--- | :--- | :--- |
| **Part 1** | Baseline, Factories & Testing Domain | Perbaiki test/build baseline, buat Factories, tulis Unit Test kalkulasi bisnis, tutup celah auth PDF | [[parts/part-1-baseline-dan-testing-domain]] |
| **Part 2** | Hapus Filament & Upgrade Laravel 13 | Lepas ketergantungan model/provider pada Filament, pindahkan API Service, ganti paket blocker, upgrade ke Laravel 13 & Pest 4 | [[parts/part-2-upgrade-laravel-13-dan-hapus-filament]] |
| **Part 3** | Fondasi Inertia + React, Auth & Dashboard | Setup Inertia + React + Vite, layout admin, Auth/2FA/SSO/Profile, serta Dashboard & 12 Widgets | [[parts/part-3-fondasi-inertia-react-dan-auth]] |
| **Part 4** | User Management, Master Data & Master Gaji | Migrasi Users, Roles/Permissions, Settings, Impersonate, 11 Master Data, 6 Master Gaji | [[parts/part-4-master-data-dan-user-management]] |
| **Part 5** | Modul Kepegawaian & Dokumen | Migrasi Pegawai CRUD + 6 relasi riwayat, Data Diri mandiri, Dokumen Kepegawaian, Export PDF/Excel | [[parts/part-5-modul-kepegawaian-dan-dokumen]] |
| **Part 6** | Modul Penggajian, Honor, Insentif, THR & Potongan | Sinkronisasi Presensi, Proses Finalisasi Gaji/Honor/Insentif, Tunjangan, Potongan, PPh21, THR, Slip PDF & Riwayat Saya | [[parts/part-6-modul-penggajian-honor-insentif-thr]] |
| **Part 7** | Penilaian Kinerja, API & Cutover Final | Penilaian Kinerja, Verifikasi & Sanggahan, Parity API Sanctum, bersih-bersih aset lama, E2E check | [[parts/part-7-penilaian-kinerja-api-dan-cutover]] |

---

## Protokol Cutover Filament (Wajib)

- Jangan menghapus paket, provider, config, route, atau file Filament sebelum pengganti Inertia untuk seluruh menu, aksi, permission, import/export, dan PDF terkait selesai serta diverifikasi.
- Untuk setiap menu, catat route lama → halaman/aksi baru dan periksa guest, role yang diizinkan, role yang ditolak, validasi, state kosong/error, serta operasi data. Tidak boleh ada tautan placeholder atau tombol tanpa aksi.
- Setelah seluruh part 3–7 lulus, lakukan Part 7 cutover: inventarisasi referensi `Filament\\` di aplikasi/config/tests, hapus artefak tersisa, `composer remove` paket Filament beserta plugin, regenerate lockfile, lalu jalankan route:list, test suite, Pint, dan build. Jangan hapus tabel/data bisnis yang dipakai fitur baru.
- Jika masih ada fungsi yang belum dipindah, cutover diblokir; dokumentasikan nama menu dan pemiliknya, bukan menghapusnya.

## Gate Penerimaan Akhir (Definition of Done Proyek)

- [ ] Aplikasi berjalan di **Laravel 13** (PHP 8.3+) tanpa sisa paket Filament di `composer.json` maupun `app/Filament/`.
- [ ] Seluruh menu di `docs/migration/inventaris-migrasi.md` tersedia di Inertia + React dengan parity fungsional penuh.
- [ ] Seluruh kalkulasi finansial & penilaian ter-cover Unit Test; seluruh endpoint ter-cover Feature Test (termasuk skenario unauthorized/403).
- [ ] `php artisan test`, `./vendor/bin/pint --test`, dan `npm run build` lulus bersih 100%.
