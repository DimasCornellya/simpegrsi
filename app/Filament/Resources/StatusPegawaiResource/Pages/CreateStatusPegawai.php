<?php

namespace App\Filament\Resources\StatusPegawaiResource\Pages;

use App\Filament\Resources\StatusPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStatusPegawai extends CreateRecord
{
    protected static string $resource = StatusPegawaiResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
