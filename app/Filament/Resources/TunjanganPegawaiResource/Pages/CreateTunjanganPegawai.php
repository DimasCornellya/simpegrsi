<?php

namespace App\Filament\Resources\TunjanganPegawaiResource\Pages;

use App\Filament\Resources\TunjanganPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTunjanganPegawai extends CreateRecord
{
    protected static string $resource = TunjanganPegawaiResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
