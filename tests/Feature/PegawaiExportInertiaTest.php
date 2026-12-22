<?php

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('authorizes and exports Pegawai as an Excel download', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('view_any_pegawai', 'web');
    $user = User::factory()->create();
    $pegawai = Pegawai::factory()->create();

    $this->actingAs($user)->get('/master-data/pegawai/export')->assertForbidden();

    $user->givePermissionTo('view_any_pegawai');
    $this->get('/master-data/pegawai/export')
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename=pegawai.xlsx');
});
