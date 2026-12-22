<?php

use App\Models\InsentifBulanan;
use App\Models\Pegawai;
use App\Models\PotonganHonorPegawai;
use App\Models\PotonganInsentifPegawai;
use App\Models\SlipHonor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function penggunaProses(array $permissions): User
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);

    return $user;
}

function honorDraft(Pegawai $pegawai, int $bruto): void
{
    $jenis = App\Models\JenisHonor::factory()->create();
    App\Models\HonorBulanan::factory()->create([
        'id_jenis_honor' => $jenis->id_jenis_honor,
        'no_induk' => $pegawai->no_induk,
        'periode' => '2025-08-16',
        'jumlah_honor_bruto' => $bruto,
        'status' => 'Draft',
    ]);
}

it('drafts and finalizes honor slips for the period', function () {
    $user = penggunaProses(['view_any_slip::honor', 'create_slip::honor']);
    $pegawai = Pegawai::factory()->create();
    honorDraft($pegawai, 500000);
    $jenisPotongan = App\Models\JenisPotonganHonor::create(['nama_jenis_potongan_honor' => 'Pajak Honor', 'default_jumlah' => 50000]);
    PotonganHonorPegawai::create(['id_jenis_potongan_honor' => $jenisPotongan->id_jenis_potongan_honor, 'no_induk' => $pegawai->no_induk, 'jumlah_potongan_honor' => 50000]);

    $this->actingAs($user)->get('/proses-honor?bulan=8&tahun=2025')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('ProsesHonor/Index')->has('rows', 1)->where('rows.0.netto', 450000));

    $this->post('/proses-honor', ['bulan' => 8, 'tahun' => 2025, 'rows' => [['no_induk' => $pegawai->no_induk, 'netto' => 1]]])
        ->assertRedirect('/proses-honor?bulan=8&tahun=2025');

    $slip = SlipHonor::where('no_induk', $pegawai->no_induk)->firstOrFail();
    expect($slip->total_honor_bruto)->toBe(500000)
        ->and($slip->total_potongan_honor)->toBe(50000)
        ->and($slip->total_honor_netto)->toBe(450000)
        ->and(App\Models\HonorBulanan::where('no_induk', $pegawai->no_induk)->value('status'))->toBe('Final');
});

it('drafts and finalizes incentives in place', function () {
    $user = penggunaProses(['view_any_slip::insentif', 'update_slip::insentif']);
    $pegawai = Pegawai::factory()->create();
    $insentif = InsentifBulanan::factory()->create([
        'no_induk' => $pegawai->no_induk,
        'periode' => '2025-08-16',
        'jumlah_insentif_bruto' => 300000,
        'status' => 'Draft',
    ]);
    $potongan = App\Models\PotonganInsentif::create(['nama_potongan_insentif' => 'Pajak Insentif', 'default_potongan_insentif' => 25000]);
    PotonganInsentifPegawai::create(['id_potongan_insentif' => $potongan->id_potongan_insentif, 'no_induk' => $pegawai->no_induk, 'jumlah_potongan_insentif' => 25000]);

    $this->actingAs($user)->get('/proses-insentif?bulan=8&tahun=2025')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('ProsesInsentif/Index')->has('rows', 1)->where('rows.0.netto', 275000));

    $this->post('/proses-insentif', ['bulan' => 8, 'tahun' => 2025])->assertRedirect('/proses-insentif?bulan=8&tahun=2025');

    $insentif->refresh();
    expect($insentif->status)->toBe('Final')
        ->and($insentif->jumlah_insentif_netto)->toBe(275000)
        ->and(App\Models\RiwayatPotonganInsentif::where('insentif_bulanan_id', $insentif->id)->count())->toBe(1);
});

it('denies the honor and incentive process pages without permission', function () {
    $this->actingAs(User::factory()->create())->get('/proses-honor')->assertForbidden();
    $this->actingAs(User::factory()->create())->get('/proses-insentif')->assertForbidden();
});
