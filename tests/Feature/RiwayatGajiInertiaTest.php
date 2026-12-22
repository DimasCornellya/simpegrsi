<?php

use App\Models\GajiBulanan;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('shows only the authenticated employee salary history in period order', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('view_any_gaji::bulanan', 'web');

    $pegawai = Pegawai::factory()->create();
    $other = Pegawai::factory()->create();
    $user = User::factory()->create(['no_induk' => $pegawai->no_induk]);
    $user->givePermissionTo('view_any_gaji::bulanan');
    $older = GajiBulanan::factory()->create(['no_induk' => $pegawai->no_induk, 'periode' => '2025-01-01']);
    $newer = GajiBulanan::factory()->create(['no_induk' => $pegawai->no_induk, 'periode' => '2025-02-01']);
    GajiBulanan::factory()->create(['no_induk' => $other->no_induk, 'periode' => '2025-03-01']);

    $this->actingAs($user)->get('/riwayat-gaji-saya')->assertInertia(fn (Assert $page) => $page
        ->component('Gaji/Riwayat')
        ->has('records.data', 2)
        ->where('records.data.0.id_gaji_bulanan', $newer->id_gaji_bulanan)
        ->where('records.data.1.id_gaji_bulanan', $older->id_gaji_bulanan));
});

it('requires authentication and salary history permission', function () {
    $this->get('/riwayat-gaji-saya')->assertRedirect('/admin/login');

    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $this->actingAs(User::factory()->create())->get('/riwayat-gaji-saya')->assertForbidden();
});
