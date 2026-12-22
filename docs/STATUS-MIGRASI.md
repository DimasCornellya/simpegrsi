---
title: Status Migrasi Laravel ke Inertia React
project: simpegrsi
updated: 2026-12-22
---

# Status Migrasi

## Kesimpulan

Migrasi **belum selesai**. Filament belum dihapus dan tidak boleh dihapus sekarang tanpa kehilangan menu/fungsi. Kondisi repository: `composer.json` masih meminta Laravel `^12.0` dan Filament 3; `app/Filament/` masih ada; belum ada app Inertia React pengganti.

## Status yang tercatat

- Part 1 Task 1.4: route PDF ditambahkan autentikasi/otorisasi; test dibuat, verifikasi perlu dijalankan kembali.
- Task 1.1: konfigurasi/test diperbarui, tetapi build dan suite belum tercatat lulus.
- Task 1.2: factory telah ditambahkan; smoke test gagal karena Eloquent tidak memiliki connection resolver (`Call to a member function connection() on null`). Perbaiki setup test Laravel/DB sebelum menganggap selesai.
- Task 1.3: beberapa tes aritmetika ada, tetapi belum mencakup dan membuktikan seluruh formula aktual.
- Part 2–7: masih berupa rencana; belum ada bukti seluruh menu sudah dipindahkan.

## Urutan penyelesaian

1. Selesaikan Part 1: test Laravel dengan DB testing terisolasi, verifikasi semua factory, audit formula aktual dan tulis test bermakna. Jalankan suite, Pint, dan build.
2. Jalankan Part 2–6 sesuai `plans/2026-12-22-laravel13-inertia-react.md`; migrasikan modul satu demi satu ke controller/form request/policy dan Inertia React. Untuk setiap menu, uji operasi, izin, validasi, dan state error/kosong.
3. Pint baseline belum bersih: `./vendor/bin/pint --test` melaporkan 357 style issues pada 461 file (kebanyakan pre-existing dan banyak di `app/Filament/`). Jangan auto-format seluruh repo sebagai bagian dari docs; perbaiki file yang disentuh saja atau jadwalkan baseline cleanup terpisah.
4. Perbarui inventaris menu `migration/inventaris-migrasi.md` dengan status dan pasangan route/menu baru. Tidak ada menu selesai hanya karena halaman dibuat; semua aksi utama mesti benar-benar bekerja.
5. Part 7: verifikasi API parity, test E2E, build produksi, dan cari seluruh referensi `Filament\\`. Hapus paket/provider/config/file Filament hanya setelah tidak ada fungsi aktif yang bergantung padanya. Pertahankan tabel/data yang dipakai aplikasi.
6. Gate akhir: `php artisan test`, `./vendor/bin/pint --test`, `npm run build`, dan pemeriksaan `composer show laravel/framework` lulus; `app/Filament/` tidak ada; tidak ada paket atau referensi runtime Filament; seluruh menu inventaris memiliki test dan implementasi Inertia yang terverifikasi.

Lihat [[index]], [[roadmap-migrasi]], [[plans/2026-12-22-laravel13-inertia-react]], dan Part 1–7 untuk rincian task. Dokumen ini mencatat status aktual, bukan menyatakan bahwa migrasi telah dilakukan.
