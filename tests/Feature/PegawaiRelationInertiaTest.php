<?php

use App\Models\Pegawai;
use App\Models\RiwayatDiklat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function pegawaiRelationUser(bool $canUpdate): User
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('update_pegawai', 'web');
    $user = User::factory()->create();
    if ($canUpdate) $user->givePermissionTo('update_pegawai');
    return $user;
}

it('authorizes and stores Pegawai relation records under the parent NIP', function () {
    $user = pegawaiRelationUser(true);
    $pegawai = Pegawai::factory()->create();

    $this->actingAs($user)->post("/master-data/pegawai/{$pegawai->no_induk}/relations/riwayat_diklat", [
        'nama_diklat' => 'Pelatihan', 'penyelenggara' => 'Instansi', 'tahun_diklat' => '2025',
    ])->assertRedirect();

    $this->assertDatabaseHas('riwayat_diklat', ['no_induk' => $pegawai->no_induk, 'nama_diklat' => 'Pelatihan']);
});

it('denies relation changes without Pegawai update permission', function () {
    $pegawai = Pegawai::factory()->create();

    $this->actingAs(pegawaiRelationUser(false))
        ->post("/master-data/pegawai/{$pegawai->no_induk}/relations/riwayat_diklat", [
            'nama_diklat' => 'Pelatihan', 'penyelenggara' => 'Instansi', 'tahun_diklat' => '2025',
        ])->assertForbidden();

    expect(RiwayatDiklat::count())->toBe(0);
});

it('deletes only a relation record belonging to the selected Pegawai', function () {
    $user = pegawaiRelationUser(true);
    $pegawai = Pegawai::factory()->create();
    $otherPegawai = Pegawai::factory()->create();
    $owned = RiwayatDiklat::create(['no_induk' => $pegawai->no_induk, 'nama_diklat' => 'Milik pegawai', 'penyelenggara' => 'Instansi', 'tahun_diklat' => '2025']);
    $other = RiwayatDiklat::create(['no_induk' => $otherPegawai->no_induk, 'nama_diklat' => 'Milik lain', 'penyelenggara' => 'Instansi', 'tahun_diklat' => '2025']);

    $this->actingAs($user)->delete("/master-data/pegawai/{$pegawai->no_induk}/relations/riwayat_diklat/{$other->getKey()}")->assertNotFound();
    $this->delete("/master-data/pegawai/{$pegawai->no_induk}/relations/riwayat_diklat/{$owned->getKey()}")->assertRedirect();

    expect(RiwayatDiklat::find($owned->getKey()))->toBeNull()
        ->and(RiwayatDiklat::find($other->getKey()))->not->toBeNull();
});
