<?php

use App\Models\Agama;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function createAgamaPermissions(array $permissions): void
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) {
        Permission::findOrCreate($permission, 'web');
    }
}

it('renders the Agama Inertia page for users with permission', function () {
    createAgamaPermissions(['view_any_agama']);
    $user = User::factory()->create();
    $user->givePermissionTo('view_any_agama');
    $agama = Agama::create(['nama_agama' => 'Islam']);

    $this->actingAs($user)->get('/master-data/agama')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agama/Index')
            ->has('agamas', 1)
            ->where('agamas.0.nama_agama', 'Islam'));
});

it('denies Agama access without the matching policy permission', function () {
    createAgamaPermissions(['view_any_agama']);
    $this->actingAs(User::factory()->create())->get('/master-data/agama')->assertForbidden();
});

it('allows authorized users to create, update, and delete Agama records', function () {
    createAgamaPermissions(['view_any_agama', 'create_agama', 'update_agama', 'delete_agama']);
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_agama', 'create_agama', 'update_agama', 'delete_agama']);

    $this->actingAs($user)->post('/master-data/agama', ['nama_agama' => 'Islam'])->assertRedirect();
    $agama = Agama::firstOrFail();
    $this->put("/master-data/agama/{$agama->id_agama}", ['nama_agama' => 'Kristen'])->assertRedirect();
    expect($agama->fresh()->nama_agama)->toBe('Kristen');
    $this->delete("/master-data/agama/{$agama->id_agama}")->assertRedirect();
    expect(Agama::count())->toBe(0);
});
