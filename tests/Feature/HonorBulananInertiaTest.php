<?php

use App\Models\HonorBulanan;
use App\Models\JenisHonor;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('manages honor bulanan and protects payroll-computed values', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (['view_any_honor::bulanan', 'create_honor::bulanan', 'update_honor::bulanan', 'delete_honor::bulanan'] as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_honor::bulanan', 'create_honor::bulanan', 'update_honor::bulanan', 'delete_honor::bulanan']);
    $pegawai = Pegawai::factory()->create();
    $jenis = JenisHonor::factory()->create();
    $this->actingAs($user)->get('/honor')->assertOk()->assertInertia(fn ($page) => $page->component('HonorBulanan/Index')->has('records', 0)->has('jenisHonor', 1));
    $this->post('/honor', [])->assertSessionHasErrors(['id_jenis_honor', 'no_induk', 'periode', 'jumlah_honor_bruto']);
    $payload = ['id_jenis_honor' => $jenis->id_jenis_honor, 'no_induk' => $pegawai->no_induk, 'periode' => '2025-08-16', 'jumlah_honor_bruto' => 125000, 'total_potongan_honor' => 999, 'jumlah_honor_netto' => 1, 'status' => 'Paid'];
    $this->post('/honor', $payload)->assertRedirect();
    $record = HonorBulanan::firstOrFail();
    expect($record->status)->toBe('Draft')->and($record->jumlah_honor_bruto)->toBe(125000);
    $this->get('/honor?periode=2025-08')->assertInertia(fn ($page) => $page->has('records', 1));
    $this->get('/honor?periode=2025-09')->assertInertia(fn ($page) => $page->has('records', 0));
    $this->put("/honor/{$record->id}", ['id_jenis_honor' => $jenis->id_jenis_honor, 'no_induk' => $pegawai->no_induk, 'periode' => '2025-08-16', 'jumlah_honor_bruto' => 150000, 'status' => 'Paid', 'jumlah_honor_netto' => 1])->assertRedirect();
    expect($record->fresh()->jumlah_honor_bruto)->toBe(150000)->and($record->fresh()->status)->toBe('Draft');
    $this->delete("/honor/{$record->id}")->assertRedirect();
    expect(HonorBulanan::count())->toBe(0);
});

it('denies honor access without the exact view permission', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('view_any_honor_bulanan', 'web');
    $this->actingAs(User::factory()->create())->get('/honor')->assertForbidden();
});
