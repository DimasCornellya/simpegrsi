<?php

use App\Models\ThrTahunan;

it('documents the incentive net formula without clamping negative results', function () {
    $bruto = 500;
    $fixed = 450;
    $pph21 = 100;
    expect($bruto - ($fixed + $pph21))->toBe(-50);
});

it('stores the declared THR amount without assuming a calculation formula', function () {
    $thr = new ThrTahunan(['periode_tahun' => 2026, 'jumlah_thr' => 1200]);
    expect($thr->jumlah_thr)->toBe(1200);
});
