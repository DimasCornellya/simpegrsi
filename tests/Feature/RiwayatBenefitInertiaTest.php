<?php

use App\Models\InsentifBulanan;
use App\Models\Pegawai;
use App\Models\SlipHonor;
use App\Models\ThrTahunan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('limits honor and incentive histories to the signed-in employee and final incentives', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $honorPermission = Permission::findOrCreate('view_any_slip::honor', 'web');
    $incentivePermission = Permission::findOrCreate('view_any_slip::insentif', 'web');
    $employee = Pegawai::factory()->create();
    $other = Pegawai::factory()->create();
    $user = User::factory()->create(['no_induk' => $employee->no_induk]);
    $user->givePermissionTo([$honorPermission, $incentivePermission]);
    SlipHonor::factory()->create(['no_induk' => $employee->no_induk, 'periode' => '2025-02-01']);
    SlipHonor::factory()->create(['no_induk' => $other->no_induk, 'periode' => '2025-03-01']);
    InsentifBulanan::factory()->create(['no_induk' => $employee->no_induk, 'periode' => '2025-02-01', 'status' => 'Final']);
    InsentifBulanan::factory()->create(['no_induk' => $employee->no_induk, 'periode' => '2025-03-01', 'status' => 'Draft']);
    InsentifBulanan::factory()->create(['no_induk' => $other->no_induk, 'periode' => '2025-04-01', 'status' => 'Final']);

    $this->actingAs($user)->get('/riwayat-honor-saya')->assertInertia(fn (Assert $page) => $page->component('Benefit/Riwayat')->where('kind', 'honor')->has('records.data', 1));
    $this->get('/riwayat-insentif-saya')->assertInertia(fn (Assert $page) => $page->component('Benefit/Riwayat')->where('kind', 'insentif')->has('records.data', 1)->where('records.data.0.status', 'Final'));
});

it('limits THR history by employee and enforces view permission for each benefit', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $permission = Permission::findOrCreate('view_any_thr::tahunan', 'web');
    $employee = Pegawai::factory()->create();
    $other = Pegawai::factory()->create();
    $user = User::factory()->create(['no_induk' => $employee->no_induk]);
    $user->givePermissionTo($permission);
    ThrTahunan::factory()->create(['no_induk' => $employee->no_induk, 'periode_tahun' => 2025]);
    ThrTahunan::factory()->create(['no_induk' => $other->no_induk, 'periode_tahun' => 2025]);

    $this->actingAs($user)->get('/riwayat-thr-saya')->assertInertia(fn (Assert $page) => $page->component('Benefit/Riwayat')->where('kind', 'thr')->has('records.data', 1));

    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $this->actingAs(User::factory()->create())->get('/riwayat-honor-saya')->assertForbidden();
    $this->get('/riwayat-insentif-saya')->assertForbidden();
});
