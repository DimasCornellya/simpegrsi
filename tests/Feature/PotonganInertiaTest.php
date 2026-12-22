<?php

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

it('manages Potongan master with exact Shield permissions and blocks referenced deletes', function () {
    potonganPermissions(['view_any_potongan', 'create_potongan', 'update_potongan', 'delete_potongan']);
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_potongan', 'create_potongan', 'update_potongan', 'delete_potongan']);

    $this->actingAs($user)->get('/master-data/potongan')->assertOk()->assertInertia(fn ($page) => $page->component('Potongan/Index')->has('records', 0));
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
