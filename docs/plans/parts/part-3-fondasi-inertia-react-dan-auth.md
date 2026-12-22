---
title: Part 3 — Fondasi Inertia.js + React, Auth & Dashboard
project: simpegrsi
updated: 2026-12-22
status: Menunggu Part 2
---

# Part 3 — Fondasi Inertia.js + React, Auth & Dashboard

**Tujuan:** Membangun kerangka frontend Inertia.js v2 + React + TypeScript + Tailwind CSS, sistem autentikasi lengkap (Login, Register, Reset Password, 2FA, Google SSO, My Profile) sesuai `KaidoSetting`, serta Dashboard dengan 12 widget statistik & monitoring.

**Prasyarat:** Part 2 selesai (aplikasi sudah berjalan di Laravel 13 tanpa Filament).

---

## Task 3.1 — Setup Inertia.js + React + Vite + Layout & Komponen Dasar

- **File Referensi:**
  - `package.json`, `vite.config.js`
  - `bootstrap/app.php`, `app/Http/Middleware/HandleInertiaRequests.php`
  - `resources/css/app.css`, `resources/views/app.blade.php`
  - `app/Providers/Filament/AdminPanelProvider.php` (referensi struktur 11 `navigationGroups` & branding logo `images/simpeg_rsi.png`)
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/InertiaFoundationTest.php`: uji response Inertia mengembalikan root view `app`, shared props `auth.user`, `auth.permissions`, `settings` (`KaidoSetting`), `flash`, dan `impersonating`.
- **Implementasi:**
  1. Install `@inertiajs/react`, `react`, `react-dom`, `@vitejs/plugin-react`, `lucide-react`, `typescript`, `@types/react`, `@types/react-dom`.
  2. Konfigurasi `vite.config.js` (aktifkan `react()` plugin, input `resources/js/app.tsx`), `tsconfig.json`, dan `resources/views/app.blade.php` (`@viteReactRefresh`, `@vite`, `@inertiaHead`, `@inertia`).
  3. Buat `HandleInertiaRequests` middleware dan daftarkan di `bootstrap/app.php` (`web` middleware group).
  4. Buat `resources/js/Layouts/AppLayout.tsx` (sidebar dengan 11 grup navigasi berbasis permission user, header user menu, toggle dark/light opsional, notifikasi, banner impersonate) dan `AuthLayout.tsx`.
  5. Buat komponen UI reusable di `resources/js/Components/`: `DataTable`, `Pagination`, `Modal`, `ConfirmDialog`, `FlashAlert`, `FormField`, `Badge`.
- **Verifikasi:**
  - `php artisan test --filter=InertiaFoundationTest` lulus.
  - `npm run build` sukses.

---

## Task 3.2 — Autentikasi, Toggle `KaidoSetting`, 2FA & Google SSO

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Pages/Login.php` (rate limit 5x, deteksi user SSO tanpa password)
  - `app/Providers/Filament/AdminPanelProvider.php` (registrasi Google SSO, auto-create user Google, toggle `login_enabled`, `registration_enabled`, `password_reset_enabled`, `sso_enabled`)
  - `app/Settings/KaidoSetting.php`
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Auth/AuthenticationTest.php`:
    - Login sukses, login gagal (password salah), rate limiting 5 kali percobaan, logout.
    - User SSO (password `null`) ditolak login form biasa dengan pesan jelas agar memakai Google SSO.
    - Toggle `KaidoSetting`: jika `registration_enabled = false` → endpoint register mengembalikan `403/404`; jika `password_reset_enabled = false` → reset password ditolak; jika `sso_enabled = false` → route Google SSO ditolak.
    - Two-Factor Authentication (enable 2FA, challenge saat login, recovery code, disable 2FA).
    - Google SSO callback (mock `Socialite::shouldReceive('driver->user')`): user baru otomatis dibuat dengan `email_verified_at` terisi dan login.
- **Implementasi:**
  1. Implementasikan Auth Controllers (atau konfigurasi `Laravel Fortify` dengan Inertia views) + `SocialiteController` untuk Google OAuth (`/auth/google/redirect`, `/auth/google/callback`).
  2. Buat halaman React: `Pages/Auth/Login.tsx`, `Register.tsx`, `ForgotPassword.tsx`, `ResetPassword.tsx`, `TwoFactorChallenge.tsx`.
  3. Perbarui `routes/web.php` untuk `/` dan `/login`.
- **Verifikasi:**
  - `php artisan test tests/Feature/Auth` lulus.
  - `npm run build` sukses.

---

## Task 3.3 — Halaman Profil Pengguna (`My Profile`), Avatar & 2FA Settings

- **File Referensi (Pelajari Dulu):**
  - Konfigurasi `BreezyCore` di `AdminPanelProvider.php` (avatar upload di disk `public`, folder `avatars`, update profil, ubah password, 2FA).
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/Auth/ProfileTest.php`:
    - Guest ditolak (`302`).
    - User update nama/email, upload avatar (validasi mime image & max size), ubah password (validasi current_password), dan kelola 2FA.
- **Implementasi:**
  1. Buat `ProfileController` (`edit`, `update`, `updatePassword`, `updateAvatar`) dengan `Storage::disk('public')`.
  2. Buat `resources/js/Pages/Profile/Edit.tsx`.
- **Verifikasi:**
  - `php artisan test --filter=ProfileTest` lulus.

---

## Task 3.4 — Dashboard & 12 Widgets Statistik Kepegawaian

- **File Referensi (Pelajari Dulu):**
  - `app/Filament/Pages/Dashboard.php`
  - `app/Filament/Widgets/Welcome.php`, `StatsOverview.php`, `Ruangan.php`, `JenjangPendidikan.php`, `StatusPegawaiChart.php`, `Profesi.php`, `DokumenKadaluarsa.php`, `KenaikanBerkala.php`, `Pensiun.php`, `PendapatanPegawaiChart.php`, `KinerjaPegawaiChart.php`, `DokumenKepegawaianWidget.php`
- **Cara Kerja:**
  - Pastikan query widget memperhatikan role/permission user (jangan membocorkan data agregasi/pendapatan pegawai lain ke pegawai biasa jika widget tersebut hanya untuk admin/kepegawaian).
- **Feature Test (Tulis Dulu - RED):**
  - `tests/Feature/DashboardTest.php`:
    - Guest redirect ke login.
    - User berizin menerima props statistik, daftar dokumen kadaluarsa < 3 bulan, kenaikan berkala < 18 bulan, pensiun tahun depan, dan data chart.
    - User non-admin hanya melihat data sesuai hak aksesnya (tidak ada kebocoran data sensitif di props Inertia).
- **Implementasi:**
  1. Buat `DashboardController` + `DashboardMetricsService` (untuk query agregasi & chart).
  2. Buat `resources/js/Pages/Dashboard.tsx` dan komponen widget (gunakan SVG/CSS chart ringan atau library chart React standar yang sederhana).
- **Verifikasi:**
  - `php artisan test --filter=DashboardTest` lulus.
  - `npm run build` sukses.
