# Status Migrasi SIMPEG

## Tujuan
Migrasi bertahap dari Laravel 12 dan Filament 3 ke Laravel stabil terbaru dengan UI Inertia React. Prioritas: pertahankan aturan bisnis, permission Shield, validasi, relasi, dan keamanan; perbaiki alur UI yang buruk saat migrasi. Jangan menghapus atau mengubah menu sebelum penggantinya tervalidasi.

## Status

- Migrasi belum selesai. Laravel 12 dan Filament 3 tetap aktif untuk menu yang belum dipindahkan.
- Inertia CRUD tersedia untuk Agama, Bidang, Jabatan, Ruangan, Status Pegawai, Jenjang Pendidikan, Profesi, Kategori Berkas, Dokumen Kepegawaian, Sasaran Kinerja, dan Pemetaan Penilai.
- Pegawai: Inertia menyediakan daftar berhalaman dengan pencarian/filter, formulir data lengkap termasuk alamat administratif berjenjang, validasi server, foto, dan CRUD berizin. Slice saat ini menambahkan input/hapus untuk enam relasi berkas/riwayat dan ekspor Excel. Filament tetap dipertahankan; UI relasi belum mendukung edit record dan akses unduh berkas belum diverifikasi.
- Kategori Berkas: permission `kategori::berkas`, soft delete.
- Dokumen Kepegawaian: permission `dokumen::kepegawaian`, PDF hingga 10 MB pada private storage, unduhan terotorisasi.
- Sasaran Kinerja: permission `sasaran::kinerja`, bobot 0–100, penghapusan ditolak jika sasaran masih punya item penilaian.
- Pemetaan Penilai: permission `pemetaan::penilai`, pilihan pegawai aktif, penilai dan pegawai berbeda, kombinasi pemetaan duplikat ditolak.
- Menu Payroll/PDF dan formulir Create Pemetaan Penilai yang sudah memiliki perubahan lokal merupakan pekerjaan lain; jangan ikutkan dalam commit migrasi tanpa pemeriksaan.

## Verifikasi

Pemeriksaan terbaru: `php artisan test tests/Feature/PegawaiRelationInertiaTest.php tests/Feature/PegawaiExportInertiaTest.php tests/Feature/LookupInertiaTest.php` lulus (15 tes, 74 assertions), `npm run build` dan `git diff --check` lulus. Pest/PHP melaporkan deprecation dari dependency, bukan kegagalan tes.

## Commit dan kelanjutan

- `42d6003`: Agama dan enam lookup awal.
- `17e3ab2`: Kategori Berkas.
- `95bb28f`: Dokumen Kepegawaian.
- `8fabd51`: Sasaran Kinerja.
- Pemetaan Penilai sudah dimigrasikan pada `64995e9` di `main`.
- Pegawai sedang dimigrasikan pada branch `migration/inertia-pegawai`; slice pertama mengganti daftar dan CRUD dasar, bukan keseluruhan menu.

Untuk tiap menu, periksa Resource Filament, model/migrasi/policy, pertahankan izin dan relasi, buat UI React/Inertia, tulis tes perilaku, verifikasi build, lalu commit di branch terpisah dan fast-forward ke `main`. Hindari perubahan pada file kerja pengguna yang tidak terkait.
