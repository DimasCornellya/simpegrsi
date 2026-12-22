<?php

use App\Models\GajiPokok;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('provides authorized Gaji Pokok CRUD with exact Shield permissions', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $permissions = ['view_any_gaji::pokok', 'create_gaji::pokok', 'update_gaji::pokok', 'delete_gaji::pokok'];
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);
    $pegawai = Pegawai::factory()->create();

    $this->actingAs($user)->get('/master-data/gaji-pokok')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('GajiPokok/Index')->has('records', 0)->has('employees', 1));
    $this->post('/master-data/gaji-pokok', [])->assertSessionHasErrors(['no_induk', 'gaji_pokok']);
    $this->post('/master-data/gaji-pokok', ['no_induk' => $pegawai->no_induk, 'gaji_pokok' => 2500000])->assertRedirect();

    $record = GajiPokok::firstOrFail();
    $this->put("/master-data/gaji-pokok/{$record->id_gaji_pokok}", ['no_induk' => $pegawai->no_induk, 'gaji_pokok' => 3000000])->assertRedirect();
    expect($record->fresh()->gaji_pokok)->toBe(3000000);
    $this->delete("/master-data/gaji-pokok/{$record->id_gaji_pokok}")->assertRedirect();
    expect(GajiPokok::count())->toBe(0)->and(GajiPokok::withTrashed()->count())->toBe(1);
});

it('denies Gaji Pokok access without view permission', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $this->actingAs(User::factory()->create())->get('/master-data/gaji-pokok')->assertForbidden();
});
