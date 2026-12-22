---
title: Part 7 — Penilaian Kinerja, API Parity & Cutover Final
project: simpegrsi
updated: 2026-12-22
status: Menunggu Part 6
---

# Part 7 — Penilaian Kinerja, API Parity & Cutover Final

**Tujuan:** Memigrasikan modul Penilaian Kinerja (admin, penilai/verifikator, dan pegawai), memverifikasi parity REST API Sanctum & OpenAPI, membersihkan seluruh sisa file/aset Filament yang tidak terpakai, dan menjalankan verifikasi akhir menyeluruh.

**Prasyarat:** Part 6 selesai.

---

## Task 7.1 — Penilaian Kinerja, Sanggahan, Verifikasi & Penilaian Saya

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Resources/PenilaianKinerjaResource.php` (CRUD, filter `status`, action `lihat_sanggahan`, `print`, `selesaikan`)
  - `app/Filament/Pages/VerifikasiPenilaian.php` & `resources/views/filament/pages/verifikasi-penilaian.blade.php`
  - `app/Filament/Pages/PenilaianSaya.php` & `resources/views/filament/pages/penilaian-saya.blade.php`
  - `app/Http/Controllers/PenilaianKinerjaController.php` (`print` + QR code verifikasi)
  - `app/Policies/PenilaianKinerjaPolicy.php`
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Penilaian/PenilaianKinerjaTest.php`:
    - CRUD `PenilaianKinerja` beserta `PenilaianKinerjaDetail` (validasi skor dalam batas item sasaran).
    - Siklus status: draft → diajukan/sanggahan → diverifikasi (`verified_at` terisi) → diselesaikan.
    - `VerifikasiPenilaian`: hanya penilai/atasan sesuai `PemetaanPenilai` (atau admin) yang boleh memverifikasi bawahan; penilai tidak bisa memverifikasi pegawai di luar pemetaannya (`403`).
    - `PenilaianSaya`: pegawai hanya melihat penilaian miliknya sendiri, bisa mengirim sanggahan jika status mengizinkan, dan cetak PDF (`penilaian.print`).
- **Implementasi:**
  1. Buat `PenilaianKinerjaController` (web CRUD, `selesaikan`, `sanggahan`), `VerifikasiPenilaianController`, `PenilaianSayaController`.
  2. Buat halaman React di `Pages/Penilaian/{Index,Create,Edit,Verifikasi,PenilaianSaya}.tsx`.
- **Verifikasi:**
  - `php artisan test tests/Feature/Penilaian` lulus.

---

## Task 7.2 — Verifikasi Parity REST API (Sanctum) & Dokumentasi OpenAPI (Scramble)

- **File Referensi:**
  - `routes/api.php`
  - `app/Http/Controllers/Api/*` (hasil migrasi Task 2.2)
  - `config/scramble.php` & `AppServiceProvider` (`Gate::define('viewApiDocs', ...)`)
- **Cara Kerja:**
  - Pastikan seluruh endpoint API yang aktif (`POST /api/login`, `POST /api/logout`, `GET /api/user`, `GET /api/pegawais`, `GET /api/pegawais/{id}`, `GET /api/gaji-bulanans/{id}`, `GET /api/insentif-bulanans/{id}`, `GET /api/slip-honors/{id}`) bekerja dengan token Sanctum dan Spatie permissions.
  - Perketat `Gate::define('viewApiDocs')` jika diperlukan agar tidak terbuka ke sembarang user di produksi (atau tetap sesuai kebijakan proyek).
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Api/OpenApiAndSanctumTest.php`: uji endpoint OpenAPI docs (`/docs/api` atau `/api.json`), token abilities, dan query builder filter/sort/include.
- **Implementasi:**
  - Rapikan `ApiController`, Resource Transformers, dan `routes/api.php`.
- **Verifikasi:**
  - `php artisan test tests/Feature/Api` lulus.

---

## Task 7.3 — Pembersihan Total Sisa Aset Filament & Verifikasi Akhir (Cutover Gate)

- **File Referensi:**
  - `resources/views/filament/` (seluruh Blade modal & page lama)
  - `resources/views/vendor/filament-socialite/`
  - `stubs/filament/` (jika ada)
  - `vite.config.js` (hapus `app/Livewire/**` dan `app/Filament/**` dari `refresh` path)
  - `public/templates/` (pastikan template import Excel tetap dipertahankan dan diakses dari controller baru)
- **Test & Verifikasi Akhir:**
  1. Pastikan tidak ada lagi referensi ke namespace `Filament\` atau `Rupadana\` atau `BezhanSalleh\` atau `Jeffgreco13\` di `app/`, `config/`, `routes/`, `bootstrap/`, `resources/`.
  2. Hapus `resources/views/filament/`, `resources/views/vendor/filament-socialite/`, dan sisa view/stub Filament yang tidak dipakai (pertahankan `resources/views/pdf/*.blade.php` karena masih dipakai DomPDF!).
  3. Jalankan full verification suite:
     - `composer validate --strict`
     - `php artisan route:list`
     - `php artisan test` (seluruh Unit + Feature Test lulus 100%)
     - `./vendor/bin/pint --test`
     - `npm run build`
  4. Lakukan smoke test end-to-end (manual/browser): login, 2FA/SSO, Dashboard, Pegawai + berkas, Proses Gaji + cetak slip, Proses Honor + cetak slip, Proses Insentif + cetak slip, Penilaian + cetak, serta User/Role/Settings.
- **Verifikasi:**
  - Semua checklist pada **Definition of Done** di `docs/plans/2026-12-22-laravel13-inertia-react.md` terpenuhi 100%.
