<?php

use App\Models\InsentifBulanan;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('manages Insentif Bulanan with exact Shield permissions', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (['view_any_slip::insentif', 'create_slip::insentif', 'update_slip::insentif', 'delete_slip::insentif'] as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create();
    $user->givePermissionTo(['view_any_slip::insentif', 'create_slip::insentif', 'update_slip::insentif', 'delete_slip::insentif']);
    $pegawai = Pegawai::factory()->create();
    Pegawai::factory()->create();
    $this->actingAs($user)->get('/insentif')->assertOk()->assertInertia(fn ($page) => $page->component('InsentifBulanan/Index')->has('records', 0)->has('employees', 2));
    $this->post('/insentif', [])->assertSessionHasErrors(['no_induk', 'periode', 'jumlah_insentif_bruto', 'total_potongan_insentif', 'jumlah_insentif_netto']);
    $data = ['no_induk' => $pegawai->no_induk, 'periode' => '2025-08-16', 'jumlah_insentif_bruto' => 500000, 'total_potongan_insentif' => 50000, 'jumlah_insentif_netto' => 450000, 'status' => 'Final'];
    $this->post('/insentif', $data)->assertRedirect();
    $record = InsentifBulanan::firstOrFail();
    expect($record->status)->toBe('Draft');
    $record->update(['status' => 'Final']);
    $data['jumlah_insentif_bruto'] = 600000;
    $this->put("/insentif/{$record->id}", $data)->assertRedirect();
    expect($record->fresh()->jumlah_insentif_bruto)->toBe(600000)->and($record->fresh()->status)->toBe('Final');
    $this->get('/insentif?status=Final')->assertInertia(fn ($page) => $page->has('records', 1));
    $this->get('/insentif?status=Draft')->assertInertia(fn ($page) => $page->has('records', 0));
    $this->get('/insentif?periode=2025-08')->assertInertia(fn ($page) => $page->has('records', 1));
    $this->get('/insentif?periode=2025-09')->assertInertia(fn ($page) => $page->has('records', 0));
    $this->delete("/insentif/{$record->id}")->assertRedirect();
    expect(InsentifBulanan::count())->toBe(0);
});

it('denies Insentif Bulanan without the exact view permission', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('view_any_insentif::bulanan', 'web');
    $this->actingAs(User::factory()->create())->get('/insentif')->assertForbidden();
});
