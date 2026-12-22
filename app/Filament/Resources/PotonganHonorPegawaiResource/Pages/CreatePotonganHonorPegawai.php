<?php

namespace App\Filament\Resources\PotonganHonorPegawaiResource\Pages;

use App\Filament\Resources\PotonganHonorPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePotonganHonorPegawai extends CreateRecord
{
    protected static string $resource = PotonganHonorPegawaiResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
