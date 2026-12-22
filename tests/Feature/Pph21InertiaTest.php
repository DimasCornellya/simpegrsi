<?php

use App\Models\Pegawai;
use App\Models\Pph21Bulanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('manages Potongan PPh 21 with exact Shield permissions', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (['view_any_pph21::bulanan', 'create_pph21::bulanan', 'update_pph21::bulanan', 'delete_pph21::bulanan'] as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_pph21::bulanan', 'create_pph21::bulanan', 'update_pph21::bulanan', 'delete_pph21::bulanan']);
    $pegawai = Pegawai::factory()->create();
    Pegawai::factory()->create();

    $this->actingAs($user)->get('/potongan/pph21')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Pph21/Index')->has('records', 0)->has('employees', 2));

    $this->post('/potongan/pph21', [])->assertSessionHasErrors(['no_induk', 'periode', 'jumlah_pph21']);
    $this->post('/potongan/pph21', ['no_induk' => $pegawai->no_induk, 'periode' => '2025-08-16', 'jumlah_pph21' => 125000])->assertRedirect();

    $record = Pph21Bulanan::firstOrFail();
    $this->get("/potongan/pph21?periode=2025-08")->assertInertia(fn ($page) => $page->has('records', 1));
    $this->get("/potongan/pph21?periode=2025-09")->assertInertia(fn ($page) => $page->has('records', 0));
    $this->get("/potongan/pph21?no_induk={$pegawai->no_induk}")->assertInertia(fn ($page) => $page->has('records', 1));

    $this->put("/potongan/pph21/{$record->id}", ['no_induk' => $pegawai->no_induk, 'periode' => '2025-08-16', 'jumlah_pph21' => 150000])->assertRedirect();
    expect($record->fresh()->jumlah_pph21)->toBe(150000);

    $this->delete("/potongan/pph21/{$record->id}")->assertRedirect();
    expect(Pph21Bulanan::count())->toBe(0);
});

it('denies Potongan PPh 21 without the exact view permission', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('view_any_pph21_bulanan', 'web');
    $this->actingAs(User::factory()->create())->get('/potongan/pph21')->assertForbidden();
});
