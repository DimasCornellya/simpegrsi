---
title: Audit Kompatibilitas Laravel 13 & Strategi Penggantian Dependensi
project: simpegrsi
updated: 2026-12-22
---

# Audit Kompatibilitas Laravel 13 & Penggantian Dependensi

## Ringkasan Keputusan

Berdasarkan arahan pemilik proyek, **Filament 3 dan seluruh pluginnya dihapus dan diganti** dengan implementasi native Laravel + Inertia.js + React. Dengan keputusan ini, seluruh blocker yang berasal dari ekosistem Filament tidak lagi menghalangi upgrade ke **Laravel 13**.

---

## 1. Daftar Paket Filament yang Dihapus & Penggantinya

| Paket Lama (`composer.json`) | Versi Terkunci | Fungsi Saat Ini | Strategi Penggantian |
| :--- | :--- | :--- | :--- |
| `filament/filament` | `3.3.33` | Panel admin, CRUD, pages, widgets | **Inertia.js (`inertiajs/inertia-laravel ^2.0`) + React** |
| `bezhansalleh/filament-shield` | `3.3.9` | UI manajemen Role/Permission & generator policy | Pertahankan `spatie/laravel-permission` (`^6.20`) + buat Controller & Halaman React Role/Permission sendiri |
| `jeffgreco13/filament-breezy` | `2.6.4` | My Profile, upload avatar, dan 2FA | `laravel/fortify` (untuk 2FA/auth) atau implementasi controller + `pragmarx/google2fa-laravel` + halaman React Profile |
| `dutchcodingcompany/filament-socialite` | `2.4.0` | Login SSO Google pada panel | Gunakan `laravel/socialite` (`^5.16`) + `socialiteproviders/google` langsung melalui `SocialiteController` |
| `hasnayeen/themes` | `3.0.24` | Theme switcher Filament | Hapus; tema dikelola lewat CSS/Tailwind di React |
| `stechstudio/filament-impersonate` | `3.16` | Impersonate user di tabel Users | Implementasi endpoint `ImpersonateController` berbasis session + policy `super_admin` |
| `pxlrbt/filament-excel` | `2.4.3` | Tombol export Excel di tabel Filament | Endpoint controller download Excel (`maatwebsite/excel` atau `openspout/openspout` / `phpoffice/phpspreadsheet`) |
| `eightynine/filament-excel-import` | `3.1.11` | Tombol import Excel di Honor, Insentif, THR, PPh21 | Endpoint upload + FormRequest + Service import Excel |
| `rupadana/filament-api-service` | `3.4.9` | REST API otomatis untuk 4 resource + token | Controller API standar di `app/Http/Controllers/Api/` + `spatie/laravel-query-builder` + `routes/api.php` (`auth:sanctum`) |
| `filament/spatie-laravel-media-library-plugin` | `3.3.33` | Tidak terpakai di model manapun | Hapus (`HasMedia` tidak digunakan di `app/Models/*`) |
| `filament/spatie-laravel-settings-plugin` | `3.3.33` | Halaman UI untuk `KaidoSetting` | Pertahankan `spatie/laravel-settings` (`^3.4`) + buat `SettingsController` & halaman React Settings |
| `owenvoke/blade-fontawesome` | `2.9.1` | Ikon `fab-google` di `AdminPanelProvider` | Hapus; gunakan SVG/ikon React (mis. `lucide-react`) |

---

## 2. Audit Paket Non-Filament untuk Laravel 13 (PHP 8.3+)

Uji dry-run Composer terisolasi (tanpa paket Filament) pada PHP 8.5.0 menunjukkan beberapa paket non-Filament perlu dinaikkan versinya atau diganti saat menuju `laravel/framework ^13.0`:

| Paket | Versi Saat Ini | Status di Laravel 13 | Tindakan |
| :--- | :--- | :--- | :--- |
| `php` | `^8.2` | Wajib `^8.3` | Naikkan constraint ke `^8.3` (Sail `8.4`, lokal `8.5.0`) |
| `laravel/framework` | `^12.0` (`12.20.0`) | Target utama | Naikkan ke `^13.0` |
| `laravel/tinker` | `^2.9` | `2.x` mengunci `illuminate/support` max `^12.0` | Naikkan ke `^3.0` |
| `pestphp/pest` & `pestphp/pest-plugin-laravel` | `^3.6` / `^3.0` | `3.x` mengunci Laravel max `^12.0` | Naikkan ke **Pest 4** (`^4.0`) |
| `resend/resend-laravel` | `^0.16.1` | `0.16.1` mengunci `illuminate/support` max `^12.0` | Naikkan ke versi terbaru yang mendukung L13, atau ganti dengan transport HTTP/SMTP Resend resmi jika belum rilis |
| `maatwebsite/excel` | `^3.1` (`3.1.64`) | Perlu verifikasi support L13 & PHP 8.5 (`openspout`/`phpspreadsheet`) | Cek versi terbaru saat Part 2; jika tetap blocker di L13, ganti seluruh Export/Import ke `phpoffice/phpspreadsheet` atau `openspout/openspout` v5 langsung via Service class |
| `dedoc/scramble` | `^0.12.10` | Perlu verifikasi support L13 | Naikkan ke versi yang kompatibel L13 (atau evaluasi ulang saat API dimigrasikan) |
| `spatie/laravel-permission` | `6.20.0` | Core RBAC | Pertahankan & update ke minor/major yang support L13 |
| `spatie/laravel-settings` | `3.4.4` | Core Settings (`KaidoSetting`) | Pertahankan & update ke versi yang support L13 |
| `spatie/laravel-query-builder` | `6.3.3` | Filter/sort API | Pertahankan & update ke versi yang support L13 |
| `barryvdh/laravel-dompdf` | `^3.1` | Cetak 6 jenis PDF | Pertahankan & update ke versi yang support L13 |
| `laravel/sanctum` | `^4.0` | Auth API token | Pertahankan & update ke versi yang support L13 |
| `laravel/socialite` & `socialiteproviders/google` | `5.21.0` / `4.1.0` | SSO Google | Pertahankan |
| `riskihajar/terbilang` | `^2.0` | Format terbilang di slip PDF | Pertahankan (atau ganti helper PHP murni jika bermasalah) |
| Dev tools (`laravel/pail`, `laravel/pint`, `laravel/sail`, `nunomaduro/collision`, `barryvdh/laravel-debugbar`, `laravel-shift/blueprint`) | Beragam | Perlu versi kompatibel L13 | Update constraint sesuai Laravel 13; hapus `laravel-shift/blueprint` jika tidak dipakai |

---

## 3. Paket Baru yang Ditambahkan

### Backend (`composer.json`)
- `inertiajs/inertia-laravel` (`^2.0`)
- `laravel/fortify` (opsional, direkomendasikan jika ingin 2FA & auth flow standar Laravel; atau custom auth controller + `pragmarx/google2fa-laravel`)
- `tightenco/ziggy` (opsional untuk named route di React, atau gunakan Wayfinder/route helper sederhana)

### Frontend (`package.json`)
- `@inertiajs/react`
- `react`, `react-dom`, `@types/react`, `@types/react-dom`
- `@vitejs/plugin-react`
- `lucide-react` (ikon UI konsisten menggantikan Heroicons/FontAwesome Blade)
- `typescript` (direkomendasikan untuk type safety props Inertia)

---

## 4. Catatan Penting dari Kode Eksisting

1. **`AppServiceProvider.php`**:
   - Memanggil `FilamentView::registerRenderHook(...)` → harus dihapus saat Filament dilepas.
   - `SocialiteWasCalled` listener tertulis `extendSocialite('discord', \SocialiteProviders\Google\Provider::class)` (salah nama provider `'discord'` padahal Google) → perbaiki menjadi `'google'` atau gunakan driver bawaan `Socialite::driver('google')`.
2. **`app/Models/User.php`**:
   - Mengimplementasikan `FilamentUser`, `HasAvatar`, dan trait `TwoFactorAuthenticatable` dari `Jeffgreco13\FilamentBreezy` → harus dilepas saat menghapus Filament.
3. **`app/Models/Pegawai.php`, `GajiBulanan.php`, `InsentifBulanan.php`, `SlipHonor.php`**:
   - Mengimplementasikan interface `Rupadana\ApiService\Contracts\HasAllowedFields/Filters/Sorts/Includes` → harus dilepas/diganti dengan trait/array konfigurasi internal sebelum `rupadana/filament-api-service` dihapus.
4. **32 Policy di `app/Policies/`**:
   - Beberapa policy (seperti `PegawaiPolicy`) memiliki placeholder `'{{ ForceDelete }}'`, `'{{ Restore }}'`, `'{{ Replicate }}'` dari generator Shield, serta `TokenPolicy` mereferensikan `Rupadana\ApiService\Models\Token`. Perlu dibersihkan.
