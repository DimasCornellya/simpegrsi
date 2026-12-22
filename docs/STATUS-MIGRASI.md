# Status Migrasi SIMPEG

## Tujuan
Migrasi bertahap dari Laravel 12 dan Filament 3 ke Laravel stabil terbaru dengan UI Inertia React. Pertahankan aturan bisnis, permission Shield, validasi, relasi, keamanan dan perbaiki alur UI yang buruk saat migrasi.

## Status

- Migrasi belum selesai. Laravel 12 dan Filament 3 masih aktif.
- Inertia CRUD tersedia untuk Agama, tujuh lookup master, Dokumen Kepegawaian, Sasaran Kinerja, Pemetaan Penilai dan Pegawai.
- Pegawai: daftar/pencarian/filter, CRUD, enam relasi add/delete, ekspor Excel. Edit relasi dan download berkas relasi belum dipindahkan.
- 31 Filament Resources masih ada. Dashboard, autentikasi/profil, admin payroll, finalisasi payroll, users/roles/settings dan modul penilaian belum parity. Tidak aman menghapus Filament atau menyatakan migrasi selesai.

## Verifikasi terakhir

- Tes Pegawai/Lookup: `php artisan test tests/Feature/PegawaiRelationInertiaTest.php tests/Feature/PegawaiExportInertiaTest.php tests/Feature/LookupInertiaTest.php` — 15 tes, 74 assertions lulus.
- `npm run build` dan `git diff --check` lulus.
- PHP/Pest memberi deprecation dari dependency/PHP 8.5.

## Batasan

- Finalisasi payroll adalah alur berisiko: perlu tes formula, idempotensi updateOrCreate, transaksi/rollback, dan replacement detail sebelum migrasi.
- Working tree berisi perubahan terdahulu yang belum di-commit. Jangan sertakan dalam commit tanpa inspeksi terpisah.
