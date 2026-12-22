<?php

namespace App\Filament\Resources\PotonganPegawaiResource\Pages;

use App\Filament\Resources\PotonganPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePotonganPegawai extends CreateRecord
{
    protected static string $resource = PotonganPegawaiResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
