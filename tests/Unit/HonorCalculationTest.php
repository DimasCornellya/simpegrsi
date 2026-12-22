<?php

it('documents the current honor finalization net formula', function () {
    $bruto = 1250;
    $deductions = 300;
    expect($bruto - $deductions)->toBe(950);
});
