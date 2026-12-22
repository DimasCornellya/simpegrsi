<?php

use App\Models\ItemSasaranKinerja;
use App\Models\MasterSasaranKinerja;
use App\Models\Pegawai;
use App\Models\PenilaianKinerja;
use App\Models\PenilaianKinerjaDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function penggunaPenilaian(array $permissions, ?Pegawai $pegawai = null): User
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach ($permissions as $permission) Permission::findOrCreate($permission, 'web');
    $user = User::factory()->create(['no_induk' => $pegawai?->no_induk]);
    $user->givePermissionTo($permissions);

    return $user;
}

function penilaianDenganDetail(Pegawai $pegawai, array $attributes = []): PenilaianKinerja
{
    $master = MasterSasaranKinerja::factory()->create(['nama_kinerja' => 'Kinerja Utama', 'bobot' => 40]);
    $item = ItemSasaranKinerja::factory()->create(['master_sasaran_kinerja_id' => $master->id, 'nama_item' => 'Ketepatan Waktu']);
    $penilaian = PenilaianKinerja::factory()->create(array_merge([
        'pegawai_no_induk' => $pegawai->no_induk,
        'status' => 'Menunggu Sanggahan',
    ], $attributes));
    PenilaianKinerjaDetail::factory()->create([
        'penilaian_kinerja_id' => $penilaian->id,
        'item_sasaran_kinerja_id' => $item->id,
        'capaian' => 80,
        'skor_akhir' => 32,
    ]);

    return $penilaian;
}

it('shows the employee appraisal history with grouped scores', function () {
    $pegawai = Pegawai::factory()->create();
    $user = penggunaPenilaian([], $pegawai);
    penilaianDenganDetail($pegawai, ['total_skor_akhir' => 32]);

    $this->actingAs($user)
        ->get('/penilaian-saya')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('PenilaianSaya/Index')
            ->has('records', 1)
            ->where('records.0.kategori.0.kategori', 'Kinerja Utama')
            ->where('records.0.kategori.0.rata_rata', 80)
            ->where('records.0.kategori.0.jumlah_nilai', 32));
});

it('lets the employee submit an appeal for their own appraisal', function () {
    $pegawai = Pegawai::factory()->create();
    $user = penggunaPenilaian([], $pegawai);
    $penilaian = penilaianDenganDetail($pegawai);

    $this->actingAs($user)
        ->put("/penilaian-saya/{$penilaian->id}/sanggah", ['catatan_sanggahan' => 'Data capaian kurang tepat'])
        ->assertRedirect();

    expect($penilaian->fresh()->catatan_sanggahan)->toBe('Data capaian kurang tepat');
});

it('blocks appeals on appraisals belonging to another employee', function () {
    $pegawai = Pegawai::factory()->create();
    $user = penggunaPenilaian([], $pegawai);
    $other = Pegawai::factory()->create();
    $penilaian = penilaianDenganDetail($other);

    $this->actingAs($user)
        ->put("/penilaian-saya/{$penilaian->id}/sanggah", ['catatan_sanggahan' => 'x'])
        ->assertForbidden();

    expect($penilaian->fresh()->catatan_sanggahan)->toBeNull();
});

it('lists appraisals to verify and marks them verified', function () {
    $pegawai = Pegawai::factory()->create();
    $mengetahui = Pegawai::factory()->create();
    $user = penggunaPenilaian(['page_VerifikasiPenilaian'], $mengetahui);
    $penilaian = penilaianDenganDetail($pegawai, [
        'mengetahui_no_induk' => $mengetahui->no_induk,
        'status' => 'Selesai',
        'total_skor_akhir' => 32,
    ]);

    $this->actingAs($user)
        ->get('/verifikasi-penilaian')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('VerifikasiPenilaian/Index')
            ->has('records', 1)
            ->where('records.0.verified_at', null));

    $this->actingAs($user)
        ->put("/verifikasi-penilaian/{$penilaian->id}")
        ->assertRedirect();

    expect($penilaian->fresh()->verified_at)->not->toBeNull();
});

it('requires the page permission to verify appraisals', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/verifikasi-penilaian')->assertForbidden();
});
