# Panduan Agent

## Tujuan proyek
- Sistem SIMPEG berbasis Laravel untuk kepegawaian, penggajian, honor, insentif, dan penilaian kinerja.
- Target framework per 22 Desember 2026: Laravel 13 (rilis 17 Maret 2026), membutuhkan PHP 8.3+. Konfirmasi ulang versi stabil sebelum upgrade.
- Arah migrasi UI: ganti Filament 3 dengan Inertia.js + React secara bertahap.
- Jangan melakukan migrasi atau mengubah fitur tanpa permintaan eksplisit. Jaga perilaku bisnis dan data yang ada.

## Stack saat ini
- Kondisi saat ini: PHP `^8.2`, Laravel `^12.0`, Filament `^3.2`; dependensi lengkap tercatat di `composer.json` dan `composer.lock`.
- Frontend memakai Vite; package manager npm (`package-lock.json`).
- Area Filament saat ini berada di `app/Filament/`; rute web/API di `routes/web.php` dan `routes/api.php`.

## Aturan implementasi
- Sebelum mengubah menu atau fitur, telusuri implementasi Filament, rute, model, otorisasi/policy, validasi, serta tes terkait.
- Migrasi UI harus mempertahankan URL atau menyediakan redirect, akses berbasis role/permission, validasi server, dan seluruh aksi CRUD, filter, ekspor/impor, unggah/unduh, serta alur bisnis yang memang tersedia.
- Bangun menu Inertia/React dengan pola yang konsisten dan komponen yang sudah ada; jangan menambah dependensi atau abstraksi tanpa kebutuhan nyata.
- Jangan menandai menu selesai hanya karena halaman tampil. Verifikasi alur pengguna, akses tanpa izin, status kosong/error/loading, dan dampak terhadap data.
- Perubahan skema database harus berupa migrasi yang aman; jangan menghapus atau mengubah data secara destruktif tanpa rencana migrasi dan persetujuan.
- Ikuti pola terdekat dalam kode dan konfigurasi formatter/linter yang tersedia. Tulis teks UI dalam Bahasa Indonesia; identifier tetap berbahasa Inggris.
- Jangan membaca, menyalin, atau menampilkan rahasia dari `.env`.

## Verifikasi
- PHP tests: `php artisan test`
- Frontend production build: `npm run build`
- Jalankan pemeriksaan terarah yang relevan setelah perubahan; laporkan kegagalan yang sudah ada terpisah dari regresi baru.

## Batas kerja migrasi
- Pengguna meminta migrasi menyeluruh dari Laravel saat ini dan Filament 3 ke Laravel stabil terbaru yang kompatibel serta Inertia.js + React. Sebelum upgrade framework, cek versi stabil terkini, PHP dan dependensi yang didukung; jangan menganggap versi roadmap masih terbaru.
- Pertahankan Filament sampai tiap bagian pengganti Inertia/React teruji dan siap dipakai. Migrasikan per alur/menu, bukan big-bang; catat dependensi, izin, route, dan kriteria penerimaan sebelum tiap bagian.
- Kerjakan migrasi end-to-end secara mandiri dalam slice kecil: implementasi, tes relevan, build, commit pada branch, push branch, lalu fast-forward ke `main` jika aman. Jangan berhenti setelah menulis dokumen/plan atau menunggu konfirmasi rutin. Jangan force-push, stage perubahan pengguna yang tak terkait, atau menghapus Filament sebelum parity semua menu terbukti.
- Targetnya setiap menu berfungsi penuh, bukan sekadar tampil: CRUD, filter, validasi, permission, relasi, ekspor/impor, file, dan alur bisnis sesuai Resource asal. Perbaikan UX boleh dilakukan bila tidak mengubah aturan bisnis. Gunakan `docs/roadmap-migrasi.md` dan `docs/STATUS-MIGRASI.md` untuk status dan keputusan; perbarui keduanya saat ada perubahan fase/status.
