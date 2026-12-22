<?php

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('manages users with exact Shield permissions', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (['view_any_user', 'create_user', 'update_user', 'delete_user'] as $permission) Permission::findOrCreate($permission, 'web');
    foreach (['view_any_role', 'create_role', 'update_role', 'delete_role'] as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_user', 'create_user', 'update_user', 'delete_user']);
    $employee = Pegawai::factory()->create();
    $role = Role::create(['name' => 'Staff', 'guard_name' => 'web']);
    $this->actingAs($user)->get('/pengguna')->assertOk()->assertInertia(fn ($page) => $page->component('User/Index')->has('records', 1)->has('records.0.roles'));
    $this->post('/pengguna', [])->assertSessionHasErrors(['name', 'email', 'password', 'no_induk', 'role']);
    $this->post('/pengguna', ['name' => 'A', 'email' => 'a@example.test', 'password' => 'password123', 'no_induk' => $employee->no_induk, 'role' => $role->name])->assertRedirect();
    $created = User::whereEmail('a@example.test')->firstOrFail();
    expect($created->password)->not->toBe('password123')->and($created->hasRole('Staff'))->toBeTrue();
    $otherRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
    $this->put("/pengguna/{$created->id}", ['name' => 'Updated', 'email' => $created->email, 'no_induk' => $employee->no_induk, 'role' => $otherRole->name])->assertRedirect();
    expect($created->fresh()->name)->toBe('Updated')->and($created->fresh()->hasRole('Manager'))->toBeTrue();
    $this->delete("/pengguna/{$created->id}")->assertRedirect();
    expect(User::find($created->id))->toBeNull();
    $this->delete("/pengguna/{$user->id}")->assertRedirect()->assertSessionHasErrors('user');
    expect(User::find($user->id))->not->toBeNull();
    Permission::findOrCreate('view_any_pengguna', 'web');
    $denied = User::factory()->create(); $denied->givePermissionTo('view_any_pengguna');
    $this->actingAs($denied)->get('/pengguna')->assertForbidden();
});

it('manages roles with exact Shield permissions', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (['view_any_role', 'create_role', 'update_role', 'delete_role', 'view_any_user'] as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_role', 'create_role', 'update_role', 'delete_role']);
    $permission = Permission::findByName('view_any_user', 'web');
    $this->actingAs($user)->get('/peran')->assertOk()->assertInertia(fn ($page) => $page->component('Role/Index')->has('records')->has('permissions'));
    $this->post('/peran', ['name' => 'Reviewer', 'permissions' => [$permission->name]])->assertRedirect();
    $role = Role::findByName('Reviewer', 'web');
    expect($role->hasPermissionTo($permission))->toBeTrue();
    $second = Permission::findOrCreate('create_user', 'web');
    $this->put("/peran/{$role->id}", ['name' => 'Editor', 'permissions' => [$second->name]])->assertRedirect();
    expect($role->fresh()->name)->toBe('Editor')->and($role->fresh()->hasPermissionTo($second))->toBeTrue()->and($role->fresh()->hasPermissionTo($permission))->toBeFalse();
    $this->delete("/peran/{$role->id}")->assertRedirect();
    expect(Role::find($role->id))->toBeNull();
    Permission::findOrCreate('view_any_peran', 'web');
    $denied = User::factory()->create(); $denied->givePermissionTo('view_any_peran');
    $this->actingAs($denied)->get('/peran')->assertForbidden();
});
