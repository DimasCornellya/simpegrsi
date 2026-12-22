<?php

use App\Models\GajiBulanan;

it('uses the current model formula for deductions and remaining salary', function () {
    $salary = new class extends GajiBulanan {
        public function getGajiPokok() { return 1000; }
        public function hitungTotalPotongan() { return 1200; }
    };
    expect($salary->hitungSisaGaji())->toBe(-200);
});
