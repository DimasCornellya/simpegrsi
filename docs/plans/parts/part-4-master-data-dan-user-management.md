---
title: Part 4 — User Management, Master Data & Master Gaji
project: simpegrsi
updated: 2026-12-22
status: Menunggu Part 3
---

# Part 4 — User Management, Master Data & Master Gaji

**Tujuan:** Memigrasikan seluruh menu administrasi sistem (Users, Roles/Permissions, Settings, Impersonate), 11 menu Master Data, dan 6 menu Master Gaji ke Inertia + React dengan pola CRUD yang seragam dan teruji.

**Prasyarat:** Part 3 selesai (Layout, Auth, dan Dashboard berfungsi).

---

## Task 4.1 — User Management, Role/Permission Matrix & Impersonate

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Resources/UserResource.php` (CRUD, filter `roles`, action `Set Role`, Export Excel, Impersonate)
  - `app/Filament/Resources/RoleResource.php` (CRUD + permission matrix `spatie/laravel-permission`)
  - `app/Policies/UserPolicy.php`, `app/Policies/RolePolicy.php`
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Admin/UserManagementTest.php`:
    - CRUD User + filter role + assign role (`Set Role`) + Export Excel User.
    - User tanpa permission `view_any_user` / `create_user` / `update_user` / `delete_user` mendapat `403`.
    - Impersonate: hanya `super_admin` yang boleh impersonate user lain (bukan diri sendiri), session menyimpan `impersonator_id`, dan endpoint `leave-impersonate` mengembalikan sesi ke admin asal. Non-admin mencoba impersonate → `403`.
  - `tests/Feature/Admin/RoleManagementTest.php`:
    - CRUD Role + sync permissions; proteksi agar role `super_admin` tidak bisa dihapus sembarangan.
- **Implementasi:**
  1. Buat `UserController`, `RoleController`, `ImpersonateController` dengan FormRequest dan `$this->authorize(...)`.
  2. Buat halaman React: `Pages/Admin/Users/{Index,Create,Edit}.tsx` dan `Pages/Admin/Roles/{Index,Create,Edit}.tsx`.
- **Verifikasi:**
  - `php artisan test tests/Feature/Admin` lulus.

---

## Task 4.2 — Pengaturan Aplikasi (`KaidoSetting`)

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Pages/ManageSetting.php`
  - `app/Settings/KaidoSetting.php`
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Admin/SettingsTest.php`:
    - User dengan permission `manage_settings` bisa melihat & menyimpan perubahan (`site_name`, `nama_bendahara`, `site_active`, `registration_enabled`, `login_enabled`, `password_reset_enabled`, `sso_enabled`).
    - User tanpa permission mendapat `403`.
    - Validasi field wajib (`site_name`, `nama_bendahara`).
- **Implementasi:**
  1. Buat `SettingsController` (`edit`, `update`) yang membaca dan menyimpan `KaidoSetting`.
  2. Buat `resources/js/Pages/Admin/Settings.tsx`.
- **Verifikasi:**
  - `php artisan test --filter=SettingsTest` lulus.

---

## Task 4.3 — Master Data Sederhana (8 Menu Referensi)

- **File Referensi (Pelajari Dulu):**
  - `AgamaResource.php`, `BidangResource.php`, `JabatanResource.php`, `JenjangPendidikanResource.php`, `ProfesiResource.php`, `RuanganResource.php`, `StatusPegawaiResource.php`, `KategoriBerkasResource.php` beserta Policy masing-masing.
- **Cara Kerja:**
  - Ke-8 menu ini memiliki pola CRUD + search + pagination + bulk delete yang sangat mirip. Gunakan controller terpisah per resource (atau base helper/trait) agar tetap eksplisit dan mudah diaudit policy-nya, serta komponen React yang reusable.
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/MasterData/SimpleMasterDataTest.php`: gunakan dataset Pest (`dataset`) untuk menguji seluruh 8 endpoint:
    - Guest `302`, Unauthorized `403`.
    - Index + search + pagination `200`.
    - Store valid (`302` + DB assert), Store invalid (`422` validation errors).
    - Update & Delete & Bulk Delete.
- **Implementasi:**
  1. Buat Controller & FormRequest untuk ke-8 master data di `app/Http/Controllers/Master/`.
  2. Buat halaman React di `resources/js/Pages/Master/` (manfaatkan komponen `DataTable` dan modal form agar ringkas).
- **Verifikasi:**
  - `php artisan test --filter=SimpleMasterDataTest` lulus.

---

## Task 4.4 — Master Data Khusus: Dokumen Kepegawaian, Pemetaan Penilai & Sasaran Kinerja

- **File Referensi (Pelajari Dulu):**
  - `DokumenKepegawaianResource.php` (upload file & action `download` dokumen)
  - `PemetaanPenilaiResource.php` (CRUD via modal, filter `penilai.nama_lengkap`)
  - `SasaranKinerjaResource.php` + `ItemsRelationManager.php` (`MasterSasaranKinerja` & `ItemSasaranKinerja`)
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/MasterData/DokumenKepegawaianTest.php`: upload file (validasi mime/size), download file (otorisasi), hapus file ikut menghapus storage jika perlu.
  - `tests/Feature/MasterData/PemetaanPenilaiTest.php`: CRUD pemetaan penilai-pegawai + filter penilai + validasi tidak duplikat.
  - `tests/Feature/MasterData/SasaranKinerjaTest.php`: CRUD `MasterSasaranKinerja` beserta CRUD nested `ItemSasaranKinerja`.
- **Implementasi:**
  1. Buat `DokumenKepegawaianController` (termasuk endpoint `download`), `PemetaanPenilaiController`, `SasaranKinerjaController` + `ItemSasaranKinerjaController`.
  2. Buat halaman React di `Pages/Master/{DokumenKepegawaian,PemetaanPenilai,SasaranKinerja}.tsx`.
- **Verifikasi:**
  - `php artisan test tests/Feature/MasterData` lulus.

---

## Task 4.5 — Master Gaji (6 Menu Referensi Penggajian)

- **File Referensi (Pelajari Dulu):**
  - `GajiPokokResource.php`, `TunjanganResource.php`, `JenisHonorResource.php`, `JenisPotonganHonorResource.php`, `PotonganResource.php`, `PotonganInsentifResource.php` beserta Policy masing-masing.
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/MasterData/MasterGajiTest.php`: gunakan Pest dataset untuk menguji CRUD, validasi nominal numerik (>= 0), bulk delete, dan otorisasi Policy pada ke-6 endpoint.
- **Implementasi:**
  1. Buat Controller & FormRequest untuk ke-6 menu di `app/Http/Controllers/MasterGaji/`.
  2. Buat halaman React di `resources/js/Pages/MasterGaji/`.
- **Verifikasi:**
  - `php artisan test --filter=MasterGajiTest` lulus.
  - `npm run build` sukses.
