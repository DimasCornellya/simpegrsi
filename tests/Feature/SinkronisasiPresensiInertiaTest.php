<?php

use App\Models\PotonganKeterlambatan;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function penggunaPresensi(array $permissions): User
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);

    return $user;
}

it('rejects users without the page permission', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/sinkronisasi-presensi')->assertForbidden();
});

it('previews late employees from the attendance API', function () {
    $user = penggunaPresensi(['page_SinkronisasiPresensi']);

    Http::fake([
        '*' => Http::response([
            'data' => [
                ['no_induk' => '1001', 'full_name' => 'Budi', 'nominal_potongan' => 12345.6],
                ['no_induk' => '1002', 'full_name' => 'Sari', 'nominal_potongan' => 0],
            ],
        ]),
    ]);

    $this->actingAs($user)
        ->get('/sinkronisasi-presensi?bulan=8&tahun=2025')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SinkronisasiPresensi/Index')
            ->where('fetched', true)
            ->where('rows', [['no_induk' => '1001', 'full_name' => 'Budi', 'nominal_potongan' => 12346]])
            ->where('can.save', true));
});

it('stores late deductions for the selected period', function () {
    $user = penggunaPresensi(['page_SinkronisasiPresensi']);
    $pegawai = Pegawai::factory()->create(['no_induk' => '1001']);

    $this->actingAs($user)->post('/sinkronisasi-presensi', [
        'bulan' => 8,
        'tahun' => 2025,
        'rows' => [['no_induk' => $pegawai->no_induk, 'nominal_potongan' => 15000]],
    ])->assertRedirect('/sinkronisasi-presensi');

    expect(PotonganKeterlambatan::where('no_induk', '1001')->first())
        ->not->toBeNull()
        ->periode->toBe('2025-08-01')
        ->nominal_potongan->toBe(15000);
});
