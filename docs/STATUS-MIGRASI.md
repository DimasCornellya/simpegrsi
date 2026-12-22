---
title: Status Migrasi Laravel ke Inertia React
project: simpegrsi
updated: 2026-12-22
---

# Status Migrasi

## Kesimpulan

Migrasi **belum selesai**. Filament belum dihapus dan tidak boleh dihapus sekarang tanpa kehilangan menu/fungsi. Kondisi repository: `composer.json` masih meminta Laravel `^12.0` dan Filament 3; `app/Filament/` masih ada; belum ada app Inertia React pengganti.

## Status yang tercatat

- Fondasi Inertia React sudah ada; Filament tetap aktif sebagai jembatan selama migrasi.
- Inertia CRUD aktif untuk Agama, Bidang, Jabatan, Ruangan, Status Pegawai, Jenjang Pendidikan, Profesi, Kategori Berkas, Dokumen Kepegawaian, dan Sasaran Kinerja.
- Kategori Berkas memakai permission `kategori::berkas` serta soft delete. Dokumen memakai `dokumen::kepegawaian`, PDF maksimal 10 MB di private storage, unduh berotorisasi. Sasaran Kinerja memakai `sasaran::kinerja`, bobot 0–100, dan penghapusan diblokir saat masih dipakai item penilaian.
- Verifikasi terbaru: `php artisan test tests/Feature/LookupInertiaTest.php` — 9 tes / 39 assertions; `npm run build` dan `git diff --check` lulus. Tes tetap ditandai deprecated akibat PHP/vendor.
- Commit yang sudah di `main`: `42d6003` (Agama + enam lookup), `17e3ab2` (Kategori Berkas), `95bb28f` (Dokumen Kepegawaian). Sasaran Kinerja adalah slice lanjutan di branch `migration/inertia-sasaran-kinerja`.
- Masih belum selesai: sisa menu master data (Dokumen Kepegawaian, Sasaran Kinerja, Pemetaan Penilai), Master Gaji, user management, pegawai, payroll, auth/dashboard, penilaian kinerja, API parity, upgrade Laravel, penghapusan Filament.
- Ada perubahan lokal lain yang tidak terkait pada working tree. Jangan sertakan dalam commit CRUD ini.
- Full suite sebelumnya gagal 27 tes; test connection/factory belum ditriase. Sail dan Pint baseline juga belum terverifikasi ulang.

## Urutan penyelesaian

1. Selesaikan Part 1: test Laravel dengan DB testing terisolasi, verifikasi semua factory, audit formula aktual dan tulis test bermakna. Jalankan suite, Pint, dan build.
2. Jalankan Part 2–6 sesuai `plans/2026-12-22-laravel13-inertia-react.md`; migrasikan modul satu demi satu ke controller/form request/policy dan Inertia React. Untuk setiap menu, uji operasi, izin, validasi, dan state error/kosong.
3. Pint baseline belum bersih: `./vendor/bin/pint --test` melaporkan 357 style issues pada 461 file (kebanyakan pre-existing dan banyak di `app/Filament/`). Jangan auto-format seluruh repo sebagai bagian dari docs; perbaiki file yang disentuh saja atau jadwalkan baseline cleanup terpisah.
4. Perbarui inventaris menu `migration/inventaris-migrasi.md` dengan status dan pasangan route/menu baru. Tidak ada menu selesai hanya karena halaman dibuat; semua aksi utama mesti benar-benar bekerja.
5. Part 7: verifikasi API parity, test E2E, build produksi, dan cari seluruh referensi `Filament\\`. Hapus paket/provider/config/file Filament hanya setelah tidak ada fungsi aktif yang bergantung padanya. Pertahankan tabel/data yang dipakai aplikasi.
6. Gate akhir: `php artisan test`, `./vendor/bin/pint --test`, `npm run build`, dan pemeriksaan `composer show laravel/framework` lulus; `app/Filament/` tidak ada; tidak ada paket atau referensi runtime Filament; seluruh menu inventaris memiliki test dan implementasi Inertia yang terverifikasi.

Lihat [[index]], [[roadmap-migrasi]], [[plans/2026-12-22-laravel13-inertia-react]], dan Part 1–7 untuk rincian task. Dokumen ini mencatat status aktual, bukan menyatakan bahwa migrasi telah dilakukan.
