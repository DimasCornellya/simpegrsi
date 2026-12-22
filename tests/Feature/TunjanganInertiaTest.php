<?php

use App\Models\Pegawai;
use App\Models\Tunjangan;
use App\Models\TunjanganPegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function tunjanganPermissions(array $permissions): void
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
}

it('manages Tunjangan master through the lookup page with exact Shield permissions', function () {
    tunjanganPermissions(['view_any_tunjangan', 'create_tunjangan', 'update_tunjangan', 'delete_tunjangan']);
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_tunjangan', 'create_tunjangan', 'update_tunjangan', 'delete_tunjangan']);

    $this->actingAs($user)->get('/master-data/tunjangan')->assertOk()->assertInertia(fn ($page) => $page->component('Lookup/Index')->where('lookup', 'tunjangan'));
    $this->post('/master-data/tunjangan', ['nama_tunjangan' => ''])->assertSessionHasErrors('nama_tunjangan');
    $this->post('/master-data/tunjangan', ['nama_tunjangan' => 'Transport'])->assertRedirect();

    $record = Tunjangan::firstOrFail();
    $this->put("/master-data/tunjangan/{$record->id_tunjangan}", ['nama_tunjangan' => 'Kehadiran'])->assertRedirect();
    expect($record->fresh()->nama_tunjangan)->toBe('Kehadiran');
    $this->delete("/master-data/tunjangan/{$record->id_tunjangan}")->assertRedirect();
    expect(Tunjangan::count())->toBe(0)->and(Tunjangan::withTrashed()->count())->toBe(1);
});

it('creates, filters, updates, and deletes Tunjangan Pegawai with exact permissions', function () {
    tunjanganPermissions(['view_any_tunjangan::pegawai', 'create_tunjangan::pegawai', 'update_tunjangan::pegawai', 'delete_tunjangan::pegawai']);
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_tunjangan::pegawai', 'create_tunjangan::pegawai', 'update_tunjangan::pegawai', 'delete_tunjangan::pegawai']);
    $pegawai = Pegawai::factory()->create();
    $other = Pegawai::factory()->create();
    $tunjangan = Tunjangan::create(['nama_tunjangan' => 'Transport']);

    $this->actingAs($user)->get('/master-data/tunjangan-pegawai')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('TunjanganPegawai/Index')->has('records', 0)->has('employees', 2)->has('allowances', 1));

    $this->post('/master-data/tunjangan-pegawai', [])->assertSessionHasErrors(['no_induk', 'id_tunjangan', 'nominal_tunjangan']);
    $this->post('/master-data/tunjangan-pegawai', ['no_induk' => $pegawai->no_induk, 'id_tunjangan' => $tunjangan->id_tunjangan, 'nominal_tunjangan' => 250000])->assertRedirect();
    $this->post('/master-data/tunjangan-pegawai', ['no_induk' => $other->no_induk, 'id_tunjangan' => $tunjangan->id_tunjangan, 'nominal_tunjangan' => 100000])->assertRedirect();

    $this->actingAs($user)->get("/master-data/tunjangan-pegawai?no_induk={$pegawai->no_induk}")
        ->assertInertia(fn ($page) => $page->has('records', 1)->where('records.0.no_induk', $pegawai->no_induk));

    $record = TunjanganPegawai::where('no_induk', $pegawai->no_induk)->firstOrFail();
    $this->put("/master-data/tunjangan-pegawai/{$record->id_tunjangan_pegawai}", ['no_induk' => $pegawai->no_induk, 'id_tunjangan' => $tunjangan->id_tunjangan, 'nominal_tunjangan' => 300000])->assertRedirect();
    expect($record->fresh()->nominal_tunjangan)->toBe(300000);
    $this->delete("/master-data/tunjangan-pegawai/{$record->id_tunjangan_pegawai}")->assertRedirect();
    expect(TunjanganPegawai::count())->toBe(1)->and(TunjanganPegawai::withTrashed()->count())->toBe(2);
});

it('denies Tunjangan Pegawai without the exact view permission', function () {
    tunjanganPermissions(['view_any_tunjangan_pegawai']);
    $this->actingAs(User::factory()->create())->get('/master-data/tunjangan-pegawai')->assertForbidden();
});
