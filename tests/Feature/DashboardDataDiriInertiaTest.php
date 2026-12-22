<?php

use App\Models\Berkas;
use App\Models\DokumenKepegawaian;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('renders the dashboard with employee statistics', function () {
    Pegawai::factory()->create(['jk' => 'L']);
    Pegawai::factory()->create(['jk' => 'P']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/Index')
            ->where('stats.pegawai', 2)
            ->where('stats.laki_laki', 1)
            ->where('stats.perempuan', 1)
            ->has('pendapatan', 12)
            ->has('kinerja', 12));
});

it('lists documents expiring within three months and upcoming salary steps', function () {
    $pegawai = Pegawai::factory()->create([
        'tgl_kenaikan' => now()->addMonths(2)->toDateString(),
    ]);
    Berkas::create([
        'no_induk' => $pegawai->no_induk,
        'nama_berkas' => 'KTP',
        'expired_at' => now()->addDays(10)->toDateString(),
    ]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertInertia(fn (Assert $page) => $page
            ->has('dokumenKadaluarsa', 1)
            ->where('dokumenKadaluarsa.0.nama_berkas', 'KTP')
            ->has('kenaikanBerkala', 1)
            ->where('kenaikanBerkala.0.no_induk', $pegawai->no_induk));
});

it('only exposes downloadable documents the user may view', function () {
    DokumenKepegawaian::create(['nama_dokumen' => 'SK CPNS', 'file_path' => 'dokumen/sk.pdf']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertInertia(fn (Assert $page) => $page->has('dokumenKepegawaian', 0));
});

it('renders the employee personal data page', function () {
    $pegawai = Pegawai::factory()->create(['nama_lengkap' => 'Budi Santoso', 'jk' => 'L']);
    $user = User::factory()->create(['no_induk' => $pegawai->no_induk]);

    $this->actingAs($user)
        ->get('/data-diri')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('DataDiri/Index')
            ->where('pegawai.nama_lengkap', 'Budi Santoso')
            ->where('pegawai.jk', 'Laki-laki'));
});

it('forbids personal data access for users without an employee record', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/data-diri')->assertForbidden();
});

it('redirects to dashboard when the linked employee no longer exists', function () {
    $pegawai = Pegawai::factory()->create();
    $user = User::factory()->create(['no_induk' => $pegawai->no_induk]);
    $pegawai->delete();

    $this->actingAs($user)->get('/data-diri')->assertRedirect('/dashboard');
});
