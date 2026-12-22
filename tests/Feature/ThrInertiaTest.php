<?php

use App\Models\Pegawai;
use App\Models\ThrTahunan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('manages THR Tahunan with exact Shield permissions', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (['view_any_thr::tahunan', 'create_thr::tahunan', 'update_thr::tahunan', 'delete_thr::tahunan'] as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_thr::tahunan', 'create_thr::tahunan', 'update_thr::tahunan', 'delete_thr::tahunan']);
    $pegawai = Pegawai::factory()->create();
    Pegawai::factory()->create();

    $this->actingAs($user)->get('/thr')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Thr/Index')->has('records', 0)->has('employees', 2));

    $this->post('/thr', [])->assertSessionHasErrors(['no_induk', 'periode_tahun', 'jumlah_thr']);
    $payload = ['no_induk' => $pegawai->no_induk, 'periode_tahun' => 2025, 'jumlah_thr' => 125000, 'keterangan' => 'THR'];
    $this->post('/thr', $payload)->assertRedirect();

    $record = ThrTahunan::firstOrFail();
    $this->get("/thr?no_induk={$pegawai->no_induk}")->assertInertia(fn ($page) => $page->has('records', 1));
    $this->get('/thr?no_induk=not-an-employee')->assertSessionHasErrors('no_induk');
    $this->get('/thr?periode_tahun=2025')->assertInertia(fn ($page) => $page->has('records', 1));
    $this->get('/thr?periode_tahun=2024')->assertInertia(fn ($page) => $page->has('records', 0));

    $this->put("/thr/{$record->id}", [...$payload, 'jumlah_thr' => 150000])->assertRedirect();
    expect($record->fresh()->jumlah_thr)->toBe(150000);

    $this->delete("/thr/{$record->id}")->assertRedirect();
    expect(ThrTahunan::count())->toBe(0);
});

it('denies THR Tahunan without the exact view permission', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('view_any_thr_tahunan', 'web');
    $user = User::factory()->create();
    $user->givePermissionTo('view_any_thr_tahunan');
    $this->actingAs($user)->get('/thr')->assertForbidden();
});
