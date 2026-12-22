<?php

use App\Models\GajiBulanan;
use App\Models\GajiPokok;
use App\Models\Pegawai;
use App\Models\StatusPegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function penggunaProsesGaji(array $permissions): User
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);

    return $user;
}

it('renders a payroll draft for the chosen period and saves it server-side', function () {
    $user = penggunaProsesGaji(['view_any_gaji::bulanan', 'create_gaji::bulanan']);

    $pegawai = Pegawai::factory()->create();
    $pegawai->update(['status_pegawai' => StatusPegawai::factory()->create(['nama_status_pegawai' => 'Aktif'])->id_status_pegawai]);
    GajiPokok::factory()->create(['no_induk' => $pegawai->no_induk, 'gaji_pokok' => 4000000]);

    $this->actingAs($user)->get('/proses-gaji?bulan=8&tahun=2025')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('ProsesGaji/Index')->has('rows', 1)->where('rows.0.sisa_gaji', 4000000));

    $this->post('/proses-gaji', ['bulan' => 8, 'tahun' => 2025, 'rows' => [['no_induk' => $pegawai->no_induk, 'sisa_gaji' => 99999999]]])
        ->assertRedirect('/proses-gaji?bulan=8&tahun=2025');

    $gaji = GajiBulanan::where('no_induk', $pegawai->no_induk)->firstOrFail();
    expect($gaji->sisa_gaji)->toBe(4000000)->and($gaji->periode)->toBe('2025-08-01');
});

it('denies the payroll page without the gaji permission', function () {
    $user = penggunaProsesGaji(['view_any_gaji::bulanan']);
    $this->actingAs($user)->get('/proses-gaji')->assertOk();

    $this->actingAs(User::factory()->create())->get('/proses-gaji')->assertForbidden();
});
