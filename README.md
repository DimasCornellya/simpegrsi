# SIMPEG RSI

Sistem Informasi Manajemen Kepegawaian untuk pengelolaan data pegawai dan proses administrasi kepegawaian. Aplikasi saat ini memakai Laravel 12 dan Filament 3.

## Fitur aplikasi

- Data pegawai, dokumen dan riwayat kepegawaian
- Master jabatan, profesi, ruangan, pendidikan, status dan data terkait
- Penggajian bulanan, tunjangan, potongan dan PPh 21
- Honor, insentif, THR dan slip terkait
- Proses sinkronisasi presensi
- Penilaian kinerja, pemetaan penilai, sanggahan dan verifikasi
- Autentikasi, role/permission, profil, 2FA dan Google SSO (sesuai konfigurasi)
- API, impor/ekspor Excel dan pembuatan PDF

## Stack saat ini

- PHP `^8.2`
- Laravel `^12.0`
- Filament `^3.2`
- Vite 5, Tailwind CSS 3 dan npm
- MySQL 8 dan Redis melalui Docker Compose/Sail

Versi paket terkunci ada di `composer.lock` dan `package-lock.json`.

## Persyaratan

- PHP 8.2+ dengan ekstensi yang dibutuhkan Laravel dan paket aplikasi
- Composer 2+
- Node.js dan npm
- MySQL 8 (atau konfigurasi database sesuai lingkungan)
- Redis bila queue/cache aplikasi memerlukannya

## Menyiapkan lingkungan lokal

1. Salin `.env.example` ke `.env`.
2. Atur nama aplikasi, database, mail dan integrasi yang digunakan. Jangan commit `.env` atau kredensial.
3. Instal dependency dan siapkan key/database:

```bash
composer install
npm ci
php artisan key:generate
php artisan migrate
```

Untuk pengembangan dengan Docker Compose/Sail, pastikan Docker berjalan dan konfigurasi `.env` sesuai. Perintah pengembangan yang tersedia:

```bash
composer run dev
```

Atau jalankan service secara terpisah:

```bash
php artisan serve
npm run dev
```

Akses URL yang ditampilkan server; panel administrasi saat ini berada di `/admin`.

## Pengujian dan build

```bash
php artisan test
npm run build
```

Tes baseline saat rencana migrasi ditulis belum bersih: tes contoh untuk `/` mengharapkan `200`, sedangkan aplikasi mengarahkan pengguna ke login (`302`). Build juga pernah gagal karena native Rollup tidak tersedia di instalasi lokal `node_modules`; gunakan `npm ci` dan cek platform sebelum menyimpulkan ada masalah kode.

## Konfigurasi rahasia

Simpan secret hanya pada environment lokal/secret manager. Jangan menambahkan `.env`, database produksi, file credential, atau hasil export yang berisi data personal ke Git. Gunakan data dummy untuk pengembangan dan tes.

## Roadmap migrasi

Target roadmap adalah Laravel 13 dan migrasi bertahap dari Filament ke Inertia.js + React. Filament belum dihapus: setiap bagian diganti hanya setelah izin, validasi, aksi, side effect dan tes parity-nya selesai.

- [Dokumentasi proyek](docs/index.md)
- [Roadmap migrasi](docs/roadmap-migrasi.md)
- [Inventaris migrasi](docs/migration/inventaris-migrasi.md)
- [Rencana task dan TDD](docs/plans/2026-12-22-laravel13-inertia-react.md)

## Kontribusi

- Ikuti `AGENTS.md` untuk batasan dan pola kerja agent.
- Untuk perubahan fitur, telusuri alur lama dan izin terlebih dahulu; tulis tes sebelum implementasi.
- Jangan mengubah formula penggajian/honor/insentif atau memigrasikan data tanpa requirement dan tes eksplisit.
- Jalankan tes yang relevan dan `npm run build` sebelum mengajukan perubahan.
