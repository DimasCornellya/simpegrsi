<?php

use App\Models\JenisPotonganHonor;
use App\Models\Pegawai;
use App\Models\PotonganHonorPegawai;
use App\Models\PotonganInsentif;
use App\Models\PotonganInsentifPegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function deductionHonorInsentifPermissions(array $permissions): void
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
}

it('manages Potongan Honor Pegawai with exact permissions', function () {
    $permissions = ['view_any_potongan::honor::pegawai', 'create_potongan::honor::pegawai', 'update_potongan::honor::pegawai', 'delete_potongan::honor::pegawai'];
    deductionHonorInsentifPermissions($permissions);
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);
    $this->actingAs($user);
    $pegawai = Pegawai::factory()->create();
    Pegawai::factory()->create();
    $option = JenisPotonganHonor::create(['nama_jenis_potongan_honor' => 'Pajak', 'default_jumlah' => 10000]);

    $this->get('/master-data/potongan-honor-pegawai')->assertOk()->assertInertia(fn ($page) => $page
        ->component('DeductionPegawai/Index')->has('records', 0)->has('employees', 2)->has('options', 1)
        ->where('amountField', 'jumlah_potongan_honor')->where('optionIdField', 'id_jenis_potongan_honor')
        ->where('endpoint', '/master-data/potongan-honor-pegawai'));
    $this->post('/master-data/potongan-honor-pegawai', [])->assertSessionHasErrors(['no_induk', 'id_jenis_potongan_honor', 'jumlah_potongan_honor']);
    $this->post('/master-data/potongan-honor-pegawai', ['no_induk' => $pegawai->no_induk, 'id_jenis_potongan_honor' => $option->id_jenis_potongan_honor, 'jumlah_potongan_honor' => 10000])->assertRedirect();
    $this->get("/master-data/potongan-honor-pegawai?no_induk={$pegawai->no_induk}")->assertInertia(fn ($page) => $page->has('records', 1));
    $record = PotonganHonorPegawai::firstOrFail();
    $this->put("/master-data/potongan-honor-pegawai/{$record->id_potongan_honor}", ['no_induk' => $pegawai->no_induk, 'id_jenis_potongan_honor' => $option->id_jenis_potongan_honor, 'jumlah_potongan_honor' => 15000])->assertRedirect();
    expect($record->fresh()->jumlah_potongan_honor)->toBe(15000);
    $this->delete("/master-data/potongan-honor-pegawai/{$record->id_potongan_honor}")->assertRedirect();
});

it('manages Potongan Insentif Pegawai with exact permissions', function () {
    $permissions = ['view_any_potongan::insentif::pegawai', 'create_potongan::insentif::pegawai', 'update_potongan::insentif::pegawai', 'delete_potongan::insentif::pegawai'];
    deductionHonorInsentifPermissions($permissions);
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);
    $this->actingAs($user);
    $pegawai = Pegawai::factory()->create();
    Pegawai::factory()->create();
    $option = PotonganInsentif::create(['nama_potongan_insentif' => 'Denda', 'default_potongan_insentif' => 12000]);
    $url = '/master-data/potongan-insentif-pegawai';

    $this->get($url)->assertOk()->assertInertia(fn ($page) => $page->component('DeductionPegawai/Index')->has('records', 0)->has('employees', 2)->has('options', 1)
        ->where('amountField', 'jumlah_potongan_insentif')->where('optionIdField', 'id_potongan_insentif')->where('endpoint', $url));
    $this->post($url, [])->assertSessionHasErrors(['no_induk', 'id_potongan_insentif', 'jumlah_potongan_insentif']);
    $this->post($url, ['no_induk' => $pegawai->no_induk, 'id_potongan_insentif' => $option->id_potongan_insentif, 'jumlah_potongan_insentif' => 12000])->assertRedirect();
    $this->get("{$url}?no_induk={$pegawai->no_induk}")->assertInertia(fn ($page) => $page->has('records', 1));
    $record = PotonganInsentifPegawai::firstOrFail();
    $this->put("{$url}/{$record->id_potongan_insentif_pegawai}", ['no_induk' => $pegawai->no_induk, 'id_potongan_insentif' => $option->id_potongan_insentif, 'jumlah_potongan_insentif' => 18000])->assertRedirect();
    expect($record->fresh()->jumlah_potongan_insentif)->toBe(18000);
    $this->delete("{$url}/{$record->id_potongan_insentif_pegawai}")->assertRedirect();
});

it('manages Potongan Insentif master through lookup', function () {
    $permissions = ['view_any_potongan::insentif', 'create_potongan::insentif', 'update_potongan::insentif', 'delete_potongan::insentif'];
    deductionHonorInsentifPermissions($permissions);
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);
    $this->actingAs($user);
    $url = '/master-data/potongan-insentif';
    $this->get($url)->assertOk()->assertInertia(fn ($page) => $page->component('Lookup/Index')->where('lookup', 'potongan-insentif')->where('amountField', 'default_potongan_insentif'));
    $this->post($url, ['nama_potongan_insentif' => 'Denda'])->assertSessionHasErrors('default_potongan_insentif');
    $this->post($url, ['nama_potongan_insentif' => 'Denda', 'default_potongan_insentif' => 10000])->assertRedirect();
    $record = PotonganInsentif::firstOrFail();
    $this->put("{$url}/{$record->id_potongan_insentif}", ['nama_potongan_insentif' => 'Koreksi', 'default_potongan_insentif' => 15000])->assertRedirect();
    expect($record->fresh()->nama_potongan_insentif)->toBe('Koreksi')->and($record->fresh()->default_potongan_insentif)->toBe(15000);
    $this->delete("{$url}/{$record->id_potongan_insentif}")->assertRedirect();
    expect(PotonganInsentif::count())->toBe(0);
});

it('denies access to Potongan Honor Pegawai without its exact permission', function () {
    deductionHonorInsentifPermissions(['view_any_potongan_honor_pegawai']);
    $this->actingAs(User::factory()->create())->get('/master-data/potongan-honor-pegawai')->assertForbidden();
});
