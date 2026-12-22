---
title: Rencana Migrasi Laravel 13 dan Inertia React
project: simpegrsi
updated: 2026-12-22
status: Rencana; belum mulai implementasi
---

# Rencana Migrasi SIMPEG: Laravel 13 dan Inertia + React

> Rencana ini untuk dikerjakan bertahap. Jangan menghapus Filament sampai pengganti tiap alur lulus tes dan penerimaan pengguna.
>
> Sebelum implementasi, baca `../migration/inventaris-migrasi.md` dan `../roadmap-migrasi.md`. Tiap task mengikuti TDD: tulis tes RED, jalankan dan pastikan gagal sesuai alasan, implementasi minimum, jalankan tes GREEN, lalu verifikasi regresi.

**Tujuan:** Upgrade aplikasi Laravel 12 ke Laravel 13, lalu mengganti UI Filament 3 dengan Inertia.js + React tanpa kehilangan alur bisnis, kontrol akses, atau data.

**Pendekatan:** Pisahkan upgrade framework dari migrasi UI. Upgrade backend lebih dulu setelah seluruh dependensi kompatibel; kemudian migrasikan per irisan vertikal dengan pola test-first. Catat hasil audit, keputusan, dan rollback sebelum perubahan berisiko.

**Stack terdeteksi:** Laravel 12.20.0; `composer.json` menyatakan PHP `^8.2`, Laravel `^12.0`, Filament `^3.2`; PHP lokal 8.5.0, Node 22.23.5. Frontend saat ini hanya entry `resources/js/app.js` dan `resources/js/bootstrap.js`; npm/Vite 5, Tailwind 3.4.13. Tes awal hanya contoh.

---

## Temuan audit awal

- Target Laravel 13 mensyaratkan PHP 8.3+. PHP lokal mencukupi, tetapi versi produksi, CI, image Docker, serta ekstensi perlu dikonfirmasi.
- Filament terpasang di 32 Resource, 14 Page, dan 12 Widget. Panel, menu, middleware, dan plugin ditentukan di `app/Providers/Filament/AdminPanelProvider.php`.
- Policy sudah tersedia untuk banyak resource di `app/Policies/`; tiap Inertia endpoint tetap wajib menegakkan izin di server.
- Domain memiliki 48 model, 66 migration, controller PDF/slip/API dan proses finalisasi payroll/honor/insentif. Alur finalisasi melakukan perubahan banyak record; perlu tes transaksi dan rollback sebelum UI dipindah.
- `routes/web.php` memiliki rute slip/PDF, print penilaian, serta root/login yang redirect ke route Filament. Rute `auth`/permission perlu dirancang ulang dan diuji untuk Inertia.
- Baseline: `php artisan test --compact` gagal pada `tests/Feature/ExampleTest.php`: GET `/` menerima 302, bukan 200 (root memang redirect ke login). Ada deprecation PHP 8.5 dari dependensi/database config. `npm run build` gagal karena native Rollup tidak ditemukan di `node_modules` (`MODULE_NOT_FOUND`). Perbaiki/klasifikasikan baseline sebelum memakai hasil tes sebagai gate migrasi.
- Repo baru diinisialisasi dan file aplikasi masih staged; jangan mengubah staging/commit/push tanpa persetujuan tersendiri.

## Aturan kerja setiap task

1. Baca alur yang ada dan tulis perilaku/otorisasi/data yang harus dipertahankan.
2. Tulis tes gagal untuk perilaku baru atau parity yang dipindahkan; jalankan tes untuk memastikan gagal karena alasan yang tepat.
3. Implementasikan kode minimum; jalankan tes terkait, lalu regresi/build yang relevan.
4. Migrasikan satu irisan vertical saja. Tambahkan tidak lebih dari yang diminta.
5. Catat hasil, command yang dijalankan, dan keputusan di dokumen ini atau ADR singkat.
6. Jangan menjalankan migration destruktif, mengubah data nyata, atau membuat UI React massal tanpa persetujuan dan verifikasi.

# Fase 0 — Baseline, scope, dan kesiapan

### Task 0.1 — Inventaris lingkungan dan jalur deploy
**Berkas:** `.env.example`, `docker-compose.yml`, CI workflow (jika ada), `composer.json`.

- Tulis versi PHP/Node/DB lokal, staging, produksi; ekstensi PHP; queue/cache/session; scheduler; storage; cara deploy.
- Catat lokasi CI dan image PHP yang harus ikut naik.
- Jangan membaca atau menyalin `.env` ke dokumentasi.
- **Tes:** validasi command/version di lingkungan lokal; minta pemilik proyek mengonfirmasi detail produksi yang tidak ada di repo.

### Task 0.2 — Baseline otomatis
**Berkas:** `tests/Feature/ExampleTest.php`, `package-lock.json`.

- Ganti test contoh root redirect dengan assertion hasil yang memang dijanjikan oleh `routes/web.php` (redirect login, name/location sesuai route).
- Instalasi frontend harus berasal dari lockfile pada lingkungan bersih; jangan mengubah dependency hanya untuk menutupi `MODULE_NOT_FOUND` sebelum penyebabnya diketahui.
- **Tes:** `php artisan test`; `npm ci`; `npm run build`. Simpan hasil sebelum migrasi.

### Task 0.3 — Matriks inventaris dan parity
**Berkas:** buat `docs/migration/inventory.md`.

- Daftar semua 32 resource, 14 halaman, 12 widget, plugin panel, API/print routes, policy, form/table/action, export/import, upload, relasi dan side effect.
- Tandai status: belum dianalisis / spesifikasi tes / implementasi / parity teruji / pengguna menerima.
- Jangan menganggap nama menu sebagai spesifikasi; baca implementasi resource/page dan model/policy yang dirujuk.
- **Tes:** pemeriksaan otomatis bahwa semua class di `app/Filament/Resources`, `Pages`, `Widgets` terwakili di inventory.

# Fase 1 — Upgrade backend Laravel 12 → 13

## Gate 1A: kompatibilitas dependency

### Task 1.1 — Audit Composer dan paket langsung
**Berkas:** `composer.json`, `composer.lock`; buat `docs/migration/laravel13-compatibility.md`.

- Ambil daftar paket langsung dan versi aktual; cek constraint Laravel 13/PHP 8.3+ dari metadata/tag resmi tiap paket.
- Fokus pada Filament 3 dan semua plugin Filament: Shield, Socialite, Excel import/export, media/settings, Breezy, Themes, API Service, impersonation. Verifikasi apakah versi terpasang mendukung Laravel 13; jangan mengasumsikan.
- Catat paket blocker, upgrade major yang diperlukan, paket tidak terawat, alternatif, bukti sumber, dan risiko.
- **Tes:** `composer validate --strict`; lakukan resolusi dry-run pada branch upgrade setelah blocker diketahui.
- **Gate:** jangan ubah dependency sebelum setiap paket runtime kritis punya status kompatibilitas dan strategi.

### Task 1.2 — Uji resolusi dependency pada branch upgrade
**Berkas:** `composer.json`, `composer.lock`.

- Naikkan constraint PHP/Laravel dan hanya paket yang perlu; pertahankan perubahan terpisah per kelompok dependency.
- Jalankan `composer update --with-all-dependencies --dry-run` lebih dahulu; simpan konflik secara ringkas, jangan paksa atau menghapus paket.
- Jika Filament/plugin tidak kompatibel dan belum ada upgrade aman, hentikan fase framework di Laravel 12; lanjutkan hanya pekerjaan inventory/test/React proof yang tidak mengganggu runtime.
- **Tes:** Composer dry-run harus berhasil tanpa platform conflict sebelum lockfile diperbarui.

### Task 1.3 — Naikkan dependency dan buat tes smoke backend
**Berkas:** `composer.json`, `composer.lock`, `tests/Feature/`.

- Setelah Gate 1.2, resolve lockfile dan commit dilakukan pemilik repo pada saat diminta; dalam eksekusi, jangan commit sendiri.
- Tambahkan tes auth/route penting dan API yang sudah ada sebelum memperbaiki kompatibilitas.
- **Tes:** `composer install`; `php artisan test`; `php artisan route:list`; `php artisan about`.

### Task 1.4 — Periksa perubahan config dan exception
**Berkas:** `bootstrap/app.php`, `config/*.php`, `routes/*.php`, tests yang menyentuh middleware/error.

- Bandingkan konfigurasi aktual dengan Laravel 13 upgrade guide; ubah hanya bila diperlukan.
- Uji route binding, CSRF, session/auth, error response API, file/PDF, queue/mail, dan scheduler.
- **Tes:** tes fitur terkait + smoke test route terproteksi dan publik.

### Task 1.5 — Stage deploy, backup, rollback
**Berkas:** `docs/runbook-upgrade.md`; deployment configs setelah audit.

- Pastikan staging dan production PHP 8.3+ serta ekstensi cocok; backup database/file tersedia; restore diuji.
- Rilis aplikasi dan perubahan schema secara expand/contract; Laravel upgrade tidak boleh bergantung pada migration destruktif.
- **Tes:** deployment staging, smoke tests, queue/scheduler check, rollback versi aplikasi dan restore drill.
- **Gate:** produksi Laravel 13 stabil sebelum migrasi UI dimulai.

# Fase 2 — Fondasi Inertia + React tanpa memutus Filament

### Task 2.1 — Pilih dan pin versi stack
**Berkas:** `composer.json`, `package.json`, `package-lock.json`.

- Pilih starter manual Laravel Inertia + React yang cocok dengan Laravel/PHP/Vite aktual. Jangan menyalin starter kit yang membawa auth/DB baru atau mengganti auth tanpa alasan.
- Pin dependency kompatibel. Jangan install paket sampai dependency dan arsitektur disetujui.
- **Tes:** Composer/npm install bersih dan build produksi.

### Task 2.2 — Layout dan endpoint Inertia awal
**Berkas:** `routes/web.php`, `app/Http/Controllers/`, `resources/js/app.js`, `resources/js/Pages/`, `resources/views/app.blade.php`, `vite.config.js`.

- Tambahkan shell Inertia berdampingan, layout admin, navigasi berbasis izin, error/loading/empty state dan responsive baseline.
- Pertahankan route panel Filament.
- **Tes:** feature test response Inertia, auth guest redirect, authenticated page access, npm build.

### Task 2.3 — Otorisasi dan kontrak data
**Berkas:** policies yang sudah ada, Form Requests, controller, tests feature.

- Pindahkan checks dengan `$this->authorize(...)`/policy dan Form Request; jangan mengandalkan menu tersembunyi atau validasi React.
- Tetapkan response props minimum, pagination/filter contract, dan serialization data.
- **Tes:** user berizin berhasil; user tanpa izin ditolak; validasi field; tidak ada PII yang tidak dibutuhkan di props.

# Fase 3 — Migrasi UI per irisan vertical

Urutan dipilih untuk memperkecil risiko, lalu dikonfirmasi dari inventory: halaman baca-only pegawai → master data sederhana → profil pegawai/dokumen → payroll dan slip → honor → insentif → penilaian → admin user/role/settings → dashboard/widgets. Jangan migrasikan tindakan finalisasi uang sebelum transaksi dan tes domain siap.

### Template task untuk setiap menu
**Berkas:** route, controller/Form Request, `resources/js/Pages/<Area>/<Menu>.tsx`, test feature/unit, inventory.

1. Dokumentasikan perilaku Filament, field, tabel, filters, izin, relasi dan side effects.
2. Tambahkan tes gagal untuk GET/props, otorisasi, validasi, dan aksi utama.
3. Jalankan test spesifik dan pastikan gagal sesuai skenario.
4. Implementasikan controller + page React paling kecil; gunakan policy server-side.
5. Jalankan tests: happy path, guest/forbidden, invalid input, boundary data, mutation/persistence, pagination/filter bila ada.
6. Jalankan `npm run build`, smoke test browser, cek keyboard/focus, responsive dan states.
7. Catat parity, route redirect, data safety, dan hasil verifikasi di inventory.
8. Dapatkan penerimaan menu sebelum menonaktifkan route Filament terkait.

### Task 3.1 — Master data low-risk
Mulai satu resource setelah inventory memvalidasi bahwa data tidak memiliki side effect finansial. Pilih Agama/Bidang/Jabatan hanya jika relation dan policy telah dipahami. CRUD, search, pagination, validation dan permission perlu feature tests.

### Task 3.2 — Data pegawai dan dokumen
Uji akses per pengguna, relasi profile, upload mime/size/visibility, download authorization, expiry status, dan file tidak dapat diakses pengguna lain. Pertahankan `PegawaiPolicy`/`DokumenKepegawaianPolicy`.

### Task 3.3 — Payroll dan cetak slip
Sebelum UI, tes perhitungan, tanggal/periode, potongan/tunjangan, kepemilikan slip, PDF content/headers, akses role, serta persistensi. Jangan mengubah rumus bisnis dalam tugas tampilan.

### Task 3.4 — Honor, insentif, THR
Tes periode, draft, finalisasi transaction/rollback, record duplikat, nilai uang, potongan, ekspor dan akses slip. Gunakan unit tests untuk kalkulasi murni dan feature tests untuk transaksi/database.

### Task 3.5 — Penilaian kinerja
Tes ownership, siklus status/draft-verifikasi, mapping penilai, batas input/skor, akses cetak, dan permission reviewer.

### Task 3.6 — Administrasi, settings, dashboard
Tes RBAC, perubahan role/permission, proteksi super-admin, penyimpanan settings, query widget dan kebocoran agregasi antar-user.

# Fase 4 — Pensiunkan Filament

### Task 4.1 — Rute dan cutover
- Untuk tiap route lama tentukan redirect ke route Inertia atau penutupan eksplisit. Jangan biarkan route lama melewati policy.
- Jalankan daftar acceptance/e2e pada user role representatif dan cek log produksi.
- **Gate:** seluruh menu/action punya tanda parity dan persetujuan pengguna.

### Task 4.2 — Hapus paket dan kode Filament
- Hanya setelah Gate 4.1, hapus plugin/dependency Filament, provider, policy hookup yang tidak lagi dipakai, view/stubs/assets terkait.
- Hapus dalam perubahan terpisah; tinjau `composer why` / pencarian penggunaan sebelum tiap penghapusan.
- **Tes:** fresh Composer install, route list, all tests, npm build, browser smoke test, composer audit.

# Definition of Done

- Tiap task punya tes yang ditulis sebelum implementasi untuk perilaku baru/migrasi.
- Unit tests untuk kalkulasi/aturan bisnis terisolasi; feature tests untuk auth, HTTP, validasi, database; e2e untuk alur lintas menu kritis.
- Parity menu, permission, URL, side effect, eksport/impor, file, PDF dan transaksi terverifikasi.
- `php artisan test`, Pint check, `npm run build`, dan suite browser kritis lulus; baseline failure dicatat, tidak disamarkan.
- Staging, backup/restore dan rollback telah diuji.
- Dokumentasi langkah dan keputusan diperbarui; Filament tidak dibuang prematur.

## Status tahap

- **Step 1 — Baseline dan inventaris:** selesai secara read-only; hasil di `docs/migration/inventaris-migrasi.md`.
- **Step 2 — Dependency compatibility audit:** belum dimulai; belum ada Composer constraint/lockfile yang diubah.
- **Step 3+ — Laravel upgrade dan UI:** belum dimulai.

## Belum diputuskan / perlu hasil audit

- Kompatibilitas Laravel 13 untuk setiap dependency langsung, termasuk plugin Filament (blocker utama).
- Versi React/Inertia/Vite yang ditetapkan dan strategi auth/layout.
- Detail lingkungan production, CI, backup, deploy, volume pengguna dan kriteria penerimaan per menu.
- Prioritas first slice dari inventory dan business owners.
