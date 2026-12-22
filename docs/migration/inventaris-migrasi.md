---
title: Inventaris Lengkap Fitur & Menu SIMPEG
project: simpegrsi
updated: 2026-12-22
status: Selesai diaudit — siap menjadi acuan migrasi per Part
---

# Inventaris Migrasi SIMPEG

Dokumen ini memetakan seluruh komponen aplikasi saat ini agar tidak ada fitur, relasi, permission, ekspor/impor, PDF, maupun endpoint API yang terlewat saat Filament dihapus dan digantikan dengan Inertia.js + React.

---

## 1. Ringkasan Baseline Teramati

- **Framework Saat Ini:** Laravel `12.20.0`, PHP constraint `^8.2` (lokal `8.5.0`, Sail `8.4`), Filament `3.3.33`.
- **Database:** 66 file migrasi, 48 Model Eloquent, 14 Seeder (+ 4 CSV wilayah), 1 Settings (`KaidoSetting`), 1 Factory (`UserFactory`).
- **Otorisasi:** `spatie/laravel-permission` dengan 32 Policy di `app/Policies/`.
- **Filament Components:** 32 Resource, 14 Page, 12 Widget, 7 RelationManager, 4 ApiService, 3 Importer, 2 Filament Exporter.
- **Non-Filament Assets:** 6 PDF Controller (`barryvdh/laravel-dompdf`), 3 Draft Excel Export (`app/Exports/`), 1 Service (`PresensiService`), 1 Auth API Controller (`Api/AuthController`).
- **Masalah Baseline yang Ditemukan:**
  1. `tests/Feature/ExampleTest.php` gagal (`GET /` mengembalikan 302 redirect ke login, bukan 200).
  2. `npm run build` gagal karena binary native Rollup tidak ada di `node_modules` (perlu `npm ci` bersih).
  3. 5 dari 6 route PDF/slip di `routes/web.php` belum memiliki middleware `auth` maupun pengecekan Policy (risiko IDOR).
  4. `GajiBulananController::generateWithPeriod` masih ada namun pemanggilannya di-comment di `ListGajiBulanans.php` (proses dipindahkan ke `ProsesGajiBulanan`).

---

## 2. Pemetaan Menu & Fitur per Modul (Target Part)

### A. Auth, Dashboard & Widgets (Target: Part 3)
| Komponen Lama | Lokasi | Fungsi & Catatan |
| :--- | :--- | :--- |
| `Login` (Page) | `app/Filament/Pages/Login.php` | Rate limit 5x, deteksi user SSO tanpa password, toggle via `KaidoSetting` (`login_enabled`, `registration_enabled`, `password_reset_enabled`, `sso_enabled`) |
| `BreezyCore` (My Profile & 2FA) | `AdminPanelProvider.php` | Edit profil, upload avatar (`public/avatars`), Two-Factor Authentication |
| `FilamentSocialitePlugin` | `AdminPanelProvider.php` | Login & auto-register via Google OAuth |
| `Dashboard` (Page) | `app/Filament/Pages/Dashboard.php` | Halaman utama setelah login |
| 12 Widgets | `app/Filament/Widgets/*.php` | `Welcome`, `StatsOverview`, `Ruangan`, `JenjangPendidikan`, `StatusPegawaiChart`, `Profesi`, `DokumenKadaluarsa` (<3 bln), `KenaikanBerkala` (<18 bln), `Pensiun` (thn depan), `PendapatanPegawaiChart` (12 bln), `KinerjaPegawaiChart` (12 bln), `DokumenKepegawaianWidget` |

### B. User Management & Sistem (Target: Part 4)
| Komponen Lama | Model | Fungsi & Catatan |
| :--- | :--- | :--- |
| `UserResource` | `User` | CRUD, View, filter `roles`, action `Set Role`, Export Excel (`UserExporter`), Impersonate user |
| `RoleResource` | `Role` (Spatie) | CRUD, View, matrix permission per resource/page |
| `ManageSetting` | `KaidoSetting` | Form setting: `site_name`, `nama_bendahara`, `site_active`, `registration_enabled`, `login_enabled`, `password_reset_enabled`, `sso_enabled` |

### C. Master Data — 11 Menu (Target: Part 4)
| Komponen Lama | Model | Fungsi Khusus |
| :--- | :--- | :--- |
| `AgamaResource` | `Agama` | CRUD + Bulk Delete |
| `BidangResource` | `Bidang` | CRUD + Bulk Delete |
| `JabatanResource` | `Jabatan` | CRUD + Bulk Delete |
| `JenjangPendidikanResource` | `JenjangPendidikan` | CRUD + Bulk Delete |
| `ProfesiResource` | `Profesi` | CRUD + Bulk Delete |
| `RuanganResource` | `Ruangan` | CRUD + Bulk Delete |
| `StatusPegawaiResource` | `StatusPegawai` | CRUD + Bulk Delete |
| `KategoriBerkasResource` | `KategoriBerkas` | CRUD + Bulk Delete |
| `DokumenKepegawaianResource` | `DokumenKepegawaian` | CRUD + Download file dokumen + Bulk Delete |
| `PemetaanPenilaiResource` | `PemetaanPenilai` | CRUD via modal, filter `penilai.nama_lengkap` |
| `SasaranKinerjaResource` | `MasterSasaranKinerja` | CRUD + `ItemsRelationManager` (`ItemSasaranKinerja`) |

### D. Master Gaji — 6 Menu (Target: Part 4)
| Komponen Lama | Model | Fungsi Khusus |
| :--- | :--- | :--- |
| `GajiPokokResource` | `GajiPokok` | CRUD + Bulk Delete |
| `TunjanganResource` | `Tunjangan` | CRUD + Bulk Delete |
| `JenisHonorResource` | `JenisHonor` | CRUD + Bulk Delete |
| `JenisPotonganHonorResource` | `JenisPotonganHonor` | CRUD + Bulk Delete |
| `PotonganResource` | `Potongan` | CRUD + Bulk Delete |
| `PotonganInsentifResource` | `PotonganInsentif` | CRUD + Bulk Delete |

### E. Kepegawaian (Target: Part 5)
| Komponen Lama | Model | Fungsi Khusus |
| :--- | :--- | :--- |
| `PegawaiResource` | `Pegawai` (PK: `no_induk`, SoftDeletes) | CRUD + Filter (`ruangan`, `jabatan`, `status_pegawai`), Export Excel (`PegawaiExporter`), Export PDF (`pegawai.export.pdf`) |
| 6 RelationManagers | `Berkas`, `RiwayatPendidikan`, `RiwayatDiklat`, `RiwayatPernikahan`, `RiwayatAnak`, `Skkenaikan` | Manajemen sub-data pada halaman detail/edit Pegawai |
| `DataDiriPegawai` (Page) | `Pegawai` | Self-service profil pegawai yang sedang login + cetak PDF data diri |

### F. Penggajian, Honor, Insentif, THR & Potongan (Target: Part 6)
| Komponen Lama | Model | Fungsi Khusus |
| :--- | :--- | :--- |
| `SinkronisasiPresensi` (Page) | - | Tarik data dari `PresensiService::getResumeRekapitulasi` dan simpan rekap presensi |
| `GajiBulananResource` | `GajiBulanan` | List, filter (`pegawai`, `bulan`, `tahun`), modal detail, cetak slip PDF, hapus |
| `ProsesGajiBulanan` (Page) | `GajiBulanan` | Generate draft, edit inline, clear draft, finalisasi DB transaction, export `GajiDraftExport` |
| `GajiPegawai` (Page) | `GajiBulanan` | Riwayat gaji pribadi pegawai login + detail & cetak slip |
| `TunjanganPegawaiResource` | `TunjanganPegawai` | CRUD tunjangan per pegawai + filter |
| `ThrTahunanResource` | `ThrTahunan` | CRUD, filter `tahun`, modal detail, cetak slip THR, download template & import Excel |
| `ThrPegawai` (Page) | `ThrTahunan` | Riwayat THR pribadi + cetak slip |
| `HonorBulananResource` | `HonorBulanan` | List & Create (Edit dinonaktifkan), filter, detail, cetak slip, import `HonorBulananImport` |
| `ProsesFinalisasiHonor` (Page) | `HonorBulanan`, `SlipHonor` | Generate draft, edit inline, clear draft, finalisasi ke `SlipHonor`, export `HonorDraftExport` |
| `SlipHonorResource` | `SlipHonor` | List slip hasil finalisasi, detail, cetak slip PDF, hapus |
| `HonorPegawai` (Page) | `SlipHonor` | Riwayat honor pribadi + cetak slip |
| `InsentifBulananResource` | `InsentifBulanan` | CRUD, filter `no_induk`, detail, cetak slip, import `InsentifBulananImport` |
| `ProsesFinalisasiInsentif` (Page) | `InsentifBulanan` | Generate draft, edit inline, clear draft, finalisasi, export `InsentifDraftExport` |
| `SlipInsentifResource` | `InsentifBulanan` | List slip insentif, filter (`bulan`, `tahun`), detail, cetak slip PDF |
| `InsentifPegawai` (Page) | `InsentifBulanan` | Riwayat insentif pribadi + cetak slip |
| `PotonganPegawaiResource` | `PotonganPegawai` | CRUD potongan gaji per pegawai |
| `PotonganHonorPegawaiResource` | `PotonganHonorPegawai` | CRUD potongan honor per pegawai |
| `PotonganInsentifPegawaiResource` | `PotonganInsentifPegawai` | CRUD potongan insentif per pegawai |
| `Pph21BulananResource` | `Pph21Bulanan` | CRUD PPh21 + download template & import `Pph21BulananImport` |

### G. Penilaian Kinerja (Target: Part 7)
| Komponen Lama | Model | Fungsi Khusus |
| :--- | :--- | :--- |
| `PenilaianKinerjaResource` | `PenilaianKinerja` | CRUD penilaian, filter `status`, action `lihat_sanggahan`, `print` (`penilaian.print`), `selesaikan` |
| `VerifikasiPenilaian` (Page) | `PenilaianKinerja` | Verifikasi penilaian bawahan oleh penilai/atasan + cetak |
| `PenilaianSaya` (Page) | `PenilaianKinerja` | Riwayat penilaian pribadi pegawai login + sanggahan/cetak |

### H. REST API & PDF Controllers (Target: Part 2 & Part 7)
- **API Services (`rupadana/filament-api-service`):**
  - `PegawaiApiService`: hanya `PaginationHandler` & `DetailHandler` yang aktif (Create/Update/Delete di-comment).
  - `GajiBulananApiService`: hanya `DetailHandler` yang aktif.
  - `InsentifBulananApiService`: hanya `DetailHandler` yang aktif.
  - `SlipHonorApiService`: hanya `DetailHandler` yang aktif.
  - `Api/AuthController`: `login` (Sanctum token dengan abilities dari Spatie permissions) & `logout`.
- **PDF Controllers (`routes/web.php`):**
  - `PegawaiPDFController@exportPdf` (`/pegawais/{id}/export-pdf`)
  - `SlipGajiController@cetak` (`/slip-gaji/{id}/cetak`)
  - `SlipInsentifController@cetak` (`/slip-insentif/{id}/cetak`)
  - `SlipHonorController@cetak` (`/slip-honor/{id}/cetak`)
  - `SlipThrController@cetak` (`/slip-thr/{id}/cetak`)
  - `PenilaianKinerjaController@print` (`/penilaian/{penilaianKinerja}/print`)
