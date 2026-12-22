<?php

it('requires authentication for every PDF route', function (string $uri) {
    $this->get($uri)->assertRedirect(route('filament.admin.auth.login'));
})->with([
    '/slip-gaji/1/cetak',
    '/slip-honor/1/cetak',
    '/slip-insentif/1/cetak',
    '/slip-thr/1/cetak',
    '/pegawais/pegawai-1/export-pdf',
    '/penilaian/1/print',
]);
