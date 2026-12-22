<?php

use App\Models\GajiPokok;
use App\Models\Pegawai;
use App\Models\PotonganKeterlambatan;
use App\Models\PotonganPegawai;
use App\Models\Pph21Bulanan;
use App\Models\SlipHonor;
use App\Models\StatusPegawai;
use App\Models\TunjanganPegawai;
use App\Services\GajiDraftCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function pegawaiDenganGaji(string $status = 'Aktif'): Pegawai
{
    $pegawai = Pegawai::factory()->create();
    $statusPegawai = StatusPegawai::factory()->create(['nama_status_pegawai' => $status]);
    $pegawai->update(['status_pegawai' => $statusPegawai->id_status_pegawai]);
    GajiPokok::factory()->create(['no_induk' => $pegawai->no_induk, 'gaji_pokok' => 5000000]);

    return $pegawai->fresh();
}

it('computes pendapatan, potongan, and sisa gaji from the payroll sources', function () {
    $pegawai = pegawaiDenganGaji();

    TunjanganPegawai::factory()->create(['no_induk' => $pegawai->no_induk, 'nominal_tunjangan' => 750000]);
    PotonganPegawai::factory()->create(['no_induk' => $pegawai->no_induk, 'jumlah' => 250000]);
    Pph21Bulanan::factory()->create(['no_induk' => $pegawai->no_induk, 'periode' => '2025-08-16', 'jumlah_pph21' => 120000]);
    SlipHonor::factory()->create(['no_induk' => $pegawai->no_induk, 'periode' => '2025-08-16', 'total_honor_netto' => 400000]);
    PotonganKeterlambatan::create(['no_induk' => $pegawai->no_induk, 'periode' => '2025-07-16', 'nominal_potongan' => 50000]);

    $rows = app(GajiDraftCalculator::class)->draft(8, 2025);

    expect($rows)->toHaveCount(1);
    $row = $rows[0];
    expect($row['gaji_pokok'])->toBe(5000000)
        ->and($row['total_tunjangan'])->toBe(750000)
        ->and($row['total_honor'])->toBe(400000)
        ->and($row['total_pendapatan'])->toBe(6150000)
        ->and($row['total_potongan'])->toBe(420000)
        ->and($row['sisa_gaji'])->toBe(5730000)
        ->and(collect($row['detail_potongan'])->pluck('nama')->all())->toContain('PPh Pasal 21', 'Potongan Keterlambatan');
});

it('skips pensioned employees and employees without gaji pokok', function () {
    pegawaiDenganGaji('Pensiun');
    $tanpaGaji = Pegawai::factory()->create();
    $tanpaGaji->update(['status_pegawai' => StatusPegawai::factory()->create(['nama_status_pegawai' => 'Aktif'])->id_status_pegawai]);

    expect(app(GajiDraftCalculator::class)->draft(8, 2025))->toBe([]);
});
