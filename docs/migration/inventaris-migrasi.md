---
title: Inventaris Migrasi SIMPEG
project: simpegrsi
updated: 2026-12-22
status: Step 1 selesai — baseline dan scope tercatat; dependency upgrade belum dimulai
---

# Step 1 — Baseline dan inventaris migrasi

Step ini hanya baca kode, catat baseline, dan petakan scope. Belum ada dependency, kode aplikasi, atau database yang dimigrasikan.

## Baseline teramati

- Laravel terpasang `12.20.0`; Filament `3.3.33`; root Composer constraint: PHP `^8.2`, Laravel `^12.0`, Filament `^3.2`.
- PHP lokal `8.5.0`; Node.js lokal `22.23.5`; Docker Compose Sail runtime PHP `8.4`. Runtime staging/produksi dan CI belum diketahui.
- Filament tercatat: 32 Resource, 14 Page, 12 Widget. Belum ada React/Inertia dependency atau page; `resources/js/app.js` hanya memuat bootstrap.
- Struktur: 48 model, 66 migration, 30+ policy, controllers PDF/slip/API, layanan sinkronisasi presensi. Tes yang ada hanya contoh Unit/Feature.
- Git: repo baru; banyak file proyek masih staged dari setup awal. Jangan reset staging, commit, atau push tanpa instruksi eksplisit.

## Hasil tes baseline

- `php artisan test --compact`: gagal pada `tests/Feature/ExampleTest.php`: `/` memberi 302 ke login, test mengharapkan 200. Ini baseline route/test mismatch, bukan bukti upgrade merusak route.
- `npm run build`: gagal karena `rollup/dist/native` tidak ditemukan di `node_modules`. Investigasi instalasi lockfile dan platform pada step frontend; jangan mengganti dependency berdasarkan error ini saja.
- PHP 8.5 menampilkan deprecation PDO MySQL SSL option dari framework/config, dan Reflection `setAccessible()` dari Pest/Collision. Tidak menghentikan perintah baseline; klasifikasikan setelah update dependency.

## Blocker Laravel 13

- Laravel 13 membutuhkan PHP 8.3+ menurut release notes. PHP lokal dan Sail runtime memenuhi minimum; versi produksi perlu dikonfirmasi.
- `composer.json` memaksa Laravel `^12.0`; Filament 3/plugin constraints perlu diperiksa. Filament dan semua plugin terkait harus di-upgrade kompatibel atau baru dihapus setelah seluruh menu dan feature selesai diganti.
- Jangan beralih ke Filament 4 semata-mata untuk memenuhi Laravel 13 tanpa audit migrasi; tujuan target tetap menghapus Filament setelah tiap part Inertia diterima.
- Tidak ada dependency changes dalam Step 1. Dry-run dependency solver dan pengecekan metadata paket ditetapkan untuk Step 2.

## Entry points dan kontrol akses

- Panel, prefix `/admin`, menu group, discovery, auth/session/CSRF, Shield, Breezy/2FA, Themes, Google SSO, API Service: `app/Providers/Filament/AdminPanelProvider.php`.
- Root dan `/login` redirect ke Filament; PDF/slip/print berada di `routes/web.php`. API `/api/user` memakai Sanctum di `routes/api.php`.
- Policy tersedia di `app/Policies/`. Inertia controller harus menegakkan policy/ownership pada server, meskipun navigasi menu menyembunyikan opsi.
- `User::canAccessPanel()` bersifat permissive; tidak boleh dianggap sebagai authorization pengganti permission spesifik.

## Menu, halaman, dan alur yang harus dipetakan

- **Data Pegawai:** Pegawai, Dokumen Kepegawaian, profile mandiri; relasi pendidikan, diklat, pernikahan, anak, dokumen, SK kenaikan; PDF; upload/download dengan otorisasi.
- **Master Data:** Agama, Bidang, Jabatan, Jenjang Pendidikan, Kategori Berkas, Profesi, Ruangan, Status Pegawai, Pemetaan Penilai, Sasaran Kinerja dan item sasaran.
- **Master Gaji:** Gaji Pokok, Jenis Honor, Jenis Potongan Honor, Potongan Gaji, Potongan Insentif, Tunjangan.
- **Gaji/THR:** Gaji Bulanan, THR Tahunan, Tunjangan Pegawai, proses payroll per periode, detail tunjangan/potongan, slip dan ekspor.
- **Honor:** Honor Bulanan, finalisasi draft → slip/detail/riwayat potongan → status final; transaksi dan rollback.
- **Insentif:** Insentif Bulanan, finalisasi draft → perhitungan potongan/PPh21 → slip/riwayat; transaksi dan rollback.
- **Potongan:** Potongan Pegawai, PPh21, potongan honor/insentif. Nama/label mirip tidak berarti model sama.
- **Penilaian:** Penilaian Kinerja, mapping penilai, Sasaran Kinerja; self-view, sanggahan, verifikasi dan cetak.
- **User Management/Sistem:** Users, Roles/Shield permission sync, impersonation, 2FA/profile/avatar, SSO, settings login/registrasi/reset, notifications.
- **Dashboard/widgets:** Stats, chart status/pendapatan/kinerja/pendidikan, dokumen kadaluarsa, kenaikan berkala, pensiun, profesi, ruangan.
- **API/import/export:** API services pada beberapa resource, Sanctum, Excel pegawai/user/honor/insentif/PPh21/THR. Verifikasi kontrak endpoint dan file yang dipakai klien sebelum mengubah UI.

## TDD gates untuk task berikutnya

Setiap part akan dimulai dari perilaku lama yang dibaca dan tes yang ditulis dulu: auth/ownership, validasi, status, total uang, side effect dan rollback. Tes harus gagal karena alasan target sebelum implementasi; baru implementasi minimum, jalankan tes terarah, tes regresi/build, lalu catat hasil. Kalkulasi payroll/honor/insentif memakai unit tests; HTTP/auth/DB pakai feature tests; alur lintas menu yang berisiko pakai browser/e2e.

## Detail class

Inventaris file lengkap dapat diregenerasi dengan:

```bash
find app/Filament/Resources -type f | sort
find app/Filament/Pages -type f | sort
find app/Filament/Widgets -type f | sort
find app/Policies -type f | sort
```

Resource, page, widget, workflow, permission, API serta contoh acceptance cases sudah dicatat di `docs/plans/2026-12-22-laravel13-inertia-react.md`. Status menu harus diperbarui di plan saat part tersebut benar-benar dikerjakan dan dites.

## Input yang belum tersedia

- Runtime PHP/Node/DB produksi/staging dan CI.
- Paket Composer kompatibel Laravel 13 (cek package constraints/changelog + solver dry-run pada Step 2).
- Urutan prioritas bisnis tiap menu; sementara urutan plan dipakai dengan risiko rendah dahulu.
