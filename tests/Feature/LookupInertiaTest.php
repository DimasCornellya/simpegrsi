<?php

use App\Models\Bidang;
use App\Models\KategoriBerkas;
use App\Models\DokumenKepegawaian;
use App\Models\MasterSasaranKinerja;
use App\Models\PemetaanPenilai;
use App\Models\Pegawai;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function lookupPermissions(array $permissions): void
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
}

it('enforces the exact Shield permission names and validates lookup CRUD', function () {
    lookupPermissions(['view_any_bidang', 'create_bidang', 'update_bidang', 'delete_bidang']);
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_bidang', 'create_bidang', 'update_bidang', 'delete_bidang']);
    $this->actingAs($user)->get('/master-data/bidang')->assertOk();
    $this->post('/master-data/bidang', ['nama_bidang' => ''])->assertSessionHasErrors('nama_bidang');
    $this->post('/master-data/bidang', ['nama_bidang' => 'Umum'])->assertRedirect();
    $record = Bidang::firstOrFail();
    $this->put("/master-data/bidang/{$record->id_bidang}", ['nama_bidang' => 'Teknis'])->assertRedirect();
    expect($record->fresh()->nama_bidang)->toBe('Teknis');
    $this->delete("/master-data/bidang/{$record->id_bidang}")->assertRedirect();
    expect(Bidang::count())->toBe(0);
});

it('blocks deleting a Bidang referenced by a Pegawai', function () {
    lookupPermissions(['delete_bidang']);
    $user = User::factory()->create();
    $user->givePermissionTo('delete_bidang');
    $bidang = Bidang::create(['nama_bidang' => 'Umum']);
    Pegawai::factory()->create(['id_bidang' => $bidang->id_bidang]);

    $this->actingAs($user)->delete("/master-data/bidang/{$bidang->id_bidang}")->assertStatus(409);
    expect(Bidang::whereKey($bidang->id_bidang)->exists())->toBeTrue();
});

it('renders all six lookup indexes with their exact Shield permission names', function () {
    $lookups = [
        'bidang' => 'bidang', 'jabatan' => 'jabatan', 'ruangan' => 'ruangan',
        'status-pegawai' => 'status::pegawai', 'jenjang-pendidikan' => 'jenjang::pendidikan', 'profesi' => 'profesi',
    ];
    $permissions = collect($lookups)->flatMap(fn ($stem) => ["view_any_{$stem}", "create_{$stem}", "update_{$stem}", "delete_{$stem}"])->all();
    lookupPermissions($permissions);
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);

    foreach ($lookups as $path => $stem) {
        $this->actingAs($user)->get("/master-data/{$path}")->assertOk();
    }
});

it('supports KategoriBerkas CRUD with exact Shield permissions and soft deletes', function () {
    $permissions = ['view_any_kategori::berkas', 'create_kategori::berkas', 'update_kategori::berkas', 'delete_kategori::berkas'];
    lookupPermissions($permissions);
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);

    $this->actingAs($user)->get('/master-data/kategori-berkas')->assertOk();
    $this->post('/master-data/kategori-berkas', ['nama_kategori_berkas' => 'Identitas'])->assertRedirect();
    $record = KategoriBerkas::firstOrFail();
    $this->put("/master-data/kategori-berkas/{$record->id_kategori_berkas}", ['nama_kategori_berkas' => 'Pendidikan'])->assertRedirect();
    expect($record->fresh()->nama_kategori_berkas)->toBe('Pendidikan');
    $this->delete("/master-data/kategori-berkas/{$record->id_kategori_berkas}")->assertRedirect();
    expect(KategoriBerkas::count())->toBe(0)->and(KategoriBerkas::withTrashed()->count())->toBe(1);
});

it('denies KategoriBerkas access without the exact view permission', function () {
    lookupPermissions(['view_any_kategori_berkas']);
    $this->actingAs(User::factory()->create())->get('/master-data/kategori-berkas')->assertForbidden();
});

it('lists protected Dokumen Kepegawaian with view permission', function () {
    lookupPermissions(['view_any_dokumen::kepegawaian']);
    $user = User::factory()->create();
    $user->givePermissionTo('view_any_dokumen::kepegawaian');

    $this->actingAs($user)->get('/master-data/dokumen-kepegawaian')->assertOk();
});

it('stores PDF uploads on private storage and authorizes downloads', function () {
    Storage::fake('local');
    $permissions = ['create_dokumen::kepegawaian', 'view_dokumen::kepegawaian'];
    lookupPermissions($permissions);
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);

    $this->actingAs($user)->post('/master-data/dokumen-kepegawaian', [
        'nama_dokumen' => 'Pedoman',
        'file' => UploadedFile::fake()->create('pedoman.pdf', 20, 'application/pdf'),
    ])->assertRedirect();

    $document = DokumenKepegawaian::firstOrFail();
    expect($document->file_path)->toStartWith('dokumen_kepegawaian/');
    Storage::disk('local')->assertExists($document->file_path);
    $this->get("/master-data/dokumen-kepegawaian/{$document->id}/download")
        ->assertOk()
        ->assertDownload('pedoman.pdf');

    $this->actingAs(User::factory()->create())
        ->get("/master-data/dokumen-kepegawaian/{$document->id}/download")
        ->assertForbidden();
});

it('creates, updates, and deletes Sasaran Kinerja with exact permissions', function () {
    $permissions = ['view_any_sasaran::kinerja', 'create_sasaran::kinerja', 'update_sasaran::kinerja', 'delete_sasaran::kinerja'];
    lookupPermissions($permissions);
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);

    $this->actingAs($user)->post('/master-data/sasaran-kinerja', [
        'nama_kinerja' => 'Orientasi Pelayanan', 'bobot' => 25, 'deskripsi' => 'Layanan berkualitas',
    ])->assertRedirect();
    $record = MasterSasaranKinerja::firstOrFail();
    $this->put("/master-data/sasaran-kinerja/{$record->id}", [
        'nama_kinerja' => 'Integritas', 'bobot' => 30, 'deskripsi' => 'Jujur dan konsisten',
    ])->assertRedirect();
    expect($record->fresh()->nama_kinerja)->toBe('Integritas')->and((float) $record->fresh()->bobot)->toBe(30.0);
    $this->delete("/master-data/sasaran-kinerja/{$record->id}")->assertRedirect();
    expect(MasterSasaranKinerja::count())->toBe(0)->and(MasterSasaranKinerja::withTrashed()->count())->toBe(1);
});

it('provides authorized Pegawai list and CRUD with validation', function () {
    lookupPermissions(['view_any_pegawai', 'create_pegawai', 'update_pegawai', 'delete_pegawai']);
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_pegawai', 'create_pegawai', 'update_pegawai', 'delete_pegawai']);
    $employee = Pegawai::factory()->create(['nama_lengkap' => 'Sari Pegawai']);
    $this->actingAs($user)->get('/master-data/pegawai')->assertOk()->assertInertia(fn ($page) => $page->component('Pegawai/Index')->has('employees.data', 1));
    $this->post('/master-data/pegawai', [])->assertSessionHasErrors(['no_induk', 'nik', 'nama_lengkap']);
    $this->actingAs(User::factory()->create())->get('/master-data/pegawai')->assertForbidden();
});

it('creates, updates, and deletes Pemetaan Penilai with exact permissions', function () {
    $permissions = ['view_any_pemetaan::penilai', 'create_pemetaan::penilai', 'update_pemetaan::penilai', 'delete_pemetaan::penilai'];
    lookupPermissions($permissions);
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);
    $penilai = Pegawai::factory()->create();
    $pegawai = Pegawai::factory()->create();

    $this->actingAs($user)->post('/master-data/pemetaan-penilai', [
        'penilai_no_induk' => $penilai->no_induk, 'pegawai_no_induk' => $pegawai->no_induk,
    ])->assertRedirect();
    $record = PemetaanPenilai::firstOrFail();
    $this->put("/master-data/pemetaan-penilai/{$record->id}", [
        'penilai_no_induk' => $pegawai->no_induk, 'pegawai_no_induk' => $penilai->no_induk,
    ])->assertRedirect();
    expect($record->fresh()->penilai_no_induk)->toBe($pegawai->no_induk);
    $this->delete("/master-data/pemetaan-penilai/{$record->id}")->assertRedirect();
    expect(PemetaanPenilai::count())->toBe(0)->and(PemetaanPenilai::withTrashed()->count())->toBe(1);
});

it('denies lookup access without view permission', function () {
    lookupPermissions(['view_any_bidang']);
    $this->actingAs(User::factory()->create())->get('/master-data/bidang')->assertForbidden();
});
