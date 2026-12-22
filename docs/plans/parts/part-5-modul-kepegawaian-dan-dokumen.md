---
title: Part 5 — Modul Kepegawaian & Dokumen
project: simpegrsi
updated: 2026-12-22
status: Menunggu Part 4
---

# Part 5 — Modul Kepegawaian & Dokumen

**Tujuan:** Memigrasikan pengelolaan data utama Pegawai beserta 6 tab relasi riwayatnya, fitur Export Excel/PDF Pegawai, dan halaman self-service Data Diri untuk masing-masing pegawai.

**Prasyarat:** Part 4 selesai (Master Data seperti Agama, Ruangan, Jabatan, Status Pegawai, Profesi, Bidang, Kategori Berkas sudah tersedia).

---

## Task 5.1 — CRUD Data Pegawai, Filter Wilayah & Export Excel/PDF

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Resources/PegawaiResource.php` (form multi-section, dependent select wilayah `Province` → `Regency` → `District` → `Village`, filter `id_ruangan`, `id_jabatan`, `status_pegawai`, action `export-pdf`, `ExportAction`)
  - `app/Models/Pegawai.php` (primary key string `no_induk`, `SoftDeletes`, method relasi wilayah/status/profesi)
  - `app/Filament/Exports/PegawaiExporter.php`
  - `app/Http/Controllers/PegawaiPDFController.php`
  - `app/Policies/PegawaiPolicy.php`
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Kepegawaian/PegawaiCrudTest.php`:
    - Index + filter (`ruangan`, `jabatan`, `status_pegawai`) + search nama/`no_induk`.
    - Create Pegawai baru (validasi `no_induk` unik, relasi master valid), Update, SoftDelete.
    - Endpoint dependent select wilayah (`/api/wilayah/regencies`, `districts`, `villages`).
    - Export Excel Pegawai (download response `200` + header xlsx) & Export PDF (`Content-Type: application/pdf`).
    - Unauthorized user (`403`) & Guest (`302`).
- **Implementasi:**
  1. Buat `PegawaiController` + `StorePegawaiRequest` + `UpdatePegawaiRequest` + endpoint JSON lookup wilayah.
  2. Buat Service/Export untuk Excel Pegawai (menggantikan `PegawaiExporter` Filament).
  3. Buat halaman React: `Pages/Pegawai/{Index,Create,Edit,Show}.tsx` dengan form bertab/berbagian dan dependent dropdown wilayah.
- **Verifikasi:**
  - `php artisan test --filter=PegawaiCrudTest` lulus.

---

## Task 5.2 — 6 Tab Relasi Riwayat Pegawai (`Berkas`, `Pendidikan`, `Diklat`, `Pernikahan`, `Anak`, `SK Kenaikan`)

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Resources/PegawaiResource/RelationManagers/BerkasRelationManager.php`
  - `RiwayatPendidikanRelationManager.php`, `RiwayatDiklatRelationManager.php`, `RiwayatPernikahanRelationManager.php`, `RiwayatAnakRelationManager.php`, `SKKenaikanRelationManager.php`
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Kepegawaian/PegawaiRelationsTest.php`:
    - CRUD masing-masing dari 6 relasi yang terikat pada `Pegawai` (`no_induk`).
    - Khusus `Berkas`: uji upload file berkas (validasi mime/size, penyimpanan di disk yang benar, endpoint download dengan otorisasi policy `PegawaiPolicy` / ownership).
    - Pastikan user tanpa `update_pegawai` tidak bisa menambah/mengubah/menghapus relasi pegawai lain (`403`).
- **Implementasi:**
  1. Buat nested controller (atau controller per relasi) di `app/Http/Controllers/Pegawai/` untuk ke-6 relasi + endpoint download berkas aman.
  2. Tambahkan komponen Tab Relasi di `resources/js/Pages/Pegawai/Edit.tsx` (atau `Show.tsx`).
- **Verifikasi:**
  - `php artisan test --filter=PegawaiRelationsTest` lulus.

---

## Task 5.3 — Halaman Self-Service `Data Diri` Pegawai Login

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Pages/DataDiriPegawai.php`
  - `resources/views/filament/pages/data-diri-pegawai.blade.php`
- **Cara Kerja:**
  - Pegawai yang login (`auth()->user()->no_induk`) dapat melihat & memperbarui data diri yang diizinkan, melihat riwayatnya, serta mencetak PDF data dirinya sendiri — namun **tidak boleh** mengedit data pegawai lain atau field sensitif (misal `no_induk` / `gaji_pokok` / `status_pegawai` jika dikunci di Filament).
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Kepegawaian/DataDiriPegawaiTest.php`:
    - User yang punya `no_induk` valid bisa akses `/data-diri` (`200`) dan menerima data `Pegawai` miliknya saja.
    - User yang belum terhubung ke `Pegawai` (`no_induk` null) ditangani dengan graceful empty/warning state (tidak crash `500`).
    - Update data diri hanya mengubah field yang diizinkan (mass-assignment protection) dan tidak bisa mengubah `no_induk` milik orang lain.
    - Cetak PDF Data Diri mengembalikan `200` (`application/pdf`).
- **Implementasi:**
  1. Buat `DataDiriController` (`show`, `update`) + `UpdateDataDiriRequest`.
  2. Buat `resources/js/Pages/Pegawai/DataDiri.tsx`.
- **Verifikasi:**
  - `php artisan test --filter=DataDiriPegawaiTest` lulus.
  - `npm run build` sukses.
