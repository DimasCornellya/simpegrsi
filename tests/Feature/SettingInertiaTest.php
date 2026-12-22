<?php

use App\Models\User;
use App\Settings\KaidoSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function initializeSettings(): void
{
    $settings = app(KaidoSetting::class);
    $settings->site_name = 'SIMPEG';
    $settings->nama_bendahara = 'Bendahara';
    $settings->site_active = false;
    $settings->registration_enabled = false;
    $settings->login_enabled = false;
    $settings->password_reset_enabled = false;
    $settings->sso_enabled = false;
    $settings->save();
}

function settingPayload(array $overrides = []): array
{
    return array_merge([
        'site_name' => 'SIMPEG',
        'nama_bendahara' => 'Bendahara',
        'site_active' => false,
        'registration_enabled' => false,
        'login_enabled' => false,
        'password_reset_enabled' => false,
        'sso_enabled' => false,
    ], $overrides);
}

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('page_ManageSetting', 'web');
    initializeSettings();
});

it('shows settings to a user with the page permission', function () {
    $user = User::factory()->create();
    $user->givePermissionTo('page_ManageSetting');

    $this->actingAs($user)->get('/pengaturan')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Setting/Edit')->where('settings.site_name', 'SIMPEG'));
});

it('denies users without the page permission on GET and PUT', function () {
    $this->actingAs(User::factory()->create())->get('/pengaturan')->assertForbidden();
    $this->put('/pengaturan', settingPayload())->assertForbidden();
});

it('updates settings', function () {
    $user = User::factory()->create();
    $user->givePermissionTo('page_ManageSetting');

    $this->actingAs($user)->put('/pengaturan', settingPayload([
        'site_name' => 'Updated SIMPEG',
        'nama_bendahara' => 'Updated Bendahara',
        'site_active' => true,
    ]))->assertRedirect();

    $settings = app(KaidoSetting::class);
    expect($settings->site_name)->toBe('Updated SIMPEG')
        ->and($settings->nama_bendahara)->toBe('Updated Bendahara')
        ->and($settings->site_active)->toBeTrue();
});

it('validates required site name', function () {
    $user = User::factory()->create();
    $user->givePermissionTo('page_ManageSetting');

    $this->actingAs($user)->put('/pengaturan', settingPayload(['site_name' => '']))
        ->assertSessionHasErrors(['site_name']);
});
