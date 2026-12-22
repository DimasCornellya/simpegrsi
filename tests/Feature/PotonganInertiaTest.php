<?php

use App\Models\JenisHonor;
use App\Models\JenisPotonganHonor;
use App\Models\Pegawai;
use App\Models\Potongan;
use App\Models\PotonganPegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function potonganPermissions(array $permissions): void
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
}

it('manages Potongan master through the lookup page and blocks referenced deletes', function () {
    potonganPermissions(['view_any_potongan', 'create_potongan', 'update_potongan', 'delete_potongan']);
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_potongan', 'create_potongan', 'update_potongan', 'delete_potongan']);

    $this->actingAs($user)->get('/master-data/potongan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Lookup/Index')->where('lookup', 'potongan')->where('amountField', 'default_jumlah'));
    $this->post('/master-data/potongan', ['nama_potongan' => 'Koperasi'])->assertSessionHasErrors('default_jumlah');
    $this->post('/master-data/potongan', ['nama_potongan' => 'Koperasi', 'default_jumlah' => 50000])->assertRedirect();

    $record = Potongan::firstOrFail();
    $this->put("/master-data/potongan/{$record->id_potongan}", ['nama_potongan' => 'Dana Sehat', 'default_jumlah' => 75000])->assertRedirect();
    expect($record->fresh()->nama_potongan)->toBe('Dana Sehat')->and($record->fresh()->default_jumlah)->toBe(75000);

    $pegawai = Pegawai::factory()->create();
    PotonganPegawai::create(['no_induk' => $pegawai->no_induk, 'id_potongan' => $record->id_potongan, 'jumlah' => 75000]);
    $this->delete("/master-data/potongan/{$record->id_potongan}")->assertStatus(409);

    PotonganPegawai::firstOrFail()->delete();
    $this->delete("/master-data/potongan/{$record->id_potongan}")->assertRedirect();
    expect(Potongan::count())->toBe(0)->and(Potongan::withTrashed()->count())->toBe(1);
});

it('manages Jenis Honor and Jenis Potongan Honor masters with exact permissions', function () {
    potonganPermissions([
        'view_any_jenis::honor', 'create_jenis::honor', 'update_jenis::honor', 'delete_jenis::honor',
        'view_any_jenis::potongan::honor', 'create_jenis::potongan::honor', 'update_jenis::potongan::honor', 'delete_jenis::potongan::honor',
    ]);
    $user = User::factory()->create();
    $user->givePermissionTo([
        'view_any_jenis::honor', 'create_jenis::honor', 'update_jenis::honor', 'delete_jenis::honor',
        'view_any_jenis::potongan::honor', 'create_jenis::potongan::honor', 'update_jenis::potongan::honor', 'delete_jenis::potongan::honor',
    ]);

    $this->actingAs($user)->get('/master-data/jenis-honor')->assertOk()->assertInertia(fn ($page) => $page->component('Lookup/Index')->where('lookup', 'jenis-honor'));
    $this->post('/master-data/jenis-honor', ['nama_jenis_honor' => 'Honorarium'])->assertRedirect();
    $jenis = JenisHonor::firstOrFail();
    $this->put("/master-data/jenis-honor/{$jenis->id_jenis_honor}", ['nama_jenis_honor' => 'Honor Kegiatan'])->assertRedirect();
    expect($jenis->fresh()->nama_jenis_honor)->toBe('Honor Kegiatan');
    $this->delete("/master-data/jenis-honor/{$jenis->id_jenis_honor}")->assertRedirect();

    $this->get('/master-data/jenis-potongan-honor')->assertOk()->assertInertia(fn ($page) => $page->where('amountField', 'default_jumlah'));
    $this->post('/master-data/jenis-potongan-honor', ['nama_jenis_potongan_honor' => 'Pajak'])->assertSessionHasErrors('default_jumlah');
    $this->post('/master-data/jenis-potongan-honor', ['nama_jenis_potongan_honor' => 'Pajak', 'default_jumlah' => 15000])->assertRedirect();
    $potonganHonor = JenisPotonganHonor::firstOrFail();
    $this->delete("/master-data/jenis-potongan-honor/{$potonganHonor->id_jenis_potongan_honor}")->assertRedirect();
    expect(JenisPotonganHonor::count())->toBe(0);
});

it('creates, filters, updates, and deletes Potongan Pegawai with exact permissions', function () {
    potonganPermissions(['view_any_potongan::pegawai', 'create_potongan::pegawai', 'update_potongan::pegawai', 'delete_potongan::pegawai']);
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_potongan::pegawai', 'create_potongan::pegawai', 'update_potongan::pegawai', 'delete_potongan::pegawai']);
    $pegawai = Pegawai::factory()->create();
    Pegawai::factory()->create();
    $potongan = Potongan::create(['nama_potongan' => 'Koperasi', 'default_jumlah' => 50000]);

    $this->actingAs($user)->get('/master-data/potongan-pegawai')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('PotonganPegawai/Index')->has('records', 0)->has('employees', 2)->has('deductions', 1));

    $this->post('/master-data/potongan-pegawai', [])->assertSessionHasErrors(['no_induk', 'id_potongan', 'jumlah']);
    $this->post('/master-data/potongan-pegawai', ['no_induk' => $pegawai->no_induk, 'id_potongan' => $potongan->id_potongan, 'jumlah' => 50000])->assertRedirect();

    $this->get("/master-data/potongan-pegawai?no_induk={$pegawai->no_induk}")
        ->assertInertia(fn ($page) => $page->has('records', 1));

    $record = PotonganPegawai::firstOrFail();
    $this->put("/master-data/potongan-pegawai/{$record->id_potongan_pegawai}", ['no_induk' => $pegawai->no_induk, 'id_potongan' => $potongan->id_potongan, 'jumlah' => 60000])->assertRedirect();
    expect($record->fresh()->jumlah)->toBe(60000);

    $this->delete("/master-data/potongan-pegawai/{$record->id_potongan_pegawai}")->assertRedirect();
    expect(PotonganPegawai::count())->toBe(0)->and(PotonganPegawai::withTrashed()->count())->toBe(1);
});

it('denies Potongan Pegawai without the exact view permission', function () {
    potonganPermissions(['view_any_potongan_pegawai']);
    $this->actingAs(User::factory()->create())->get('/master-data/potongan-pegawai')->assertForbidden();
});
