<?php

namespace App\Filament\Resources\SasaranKinerjaResource\Pages;

use App\Filament\Resources\SasaranKinerjaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSasaranKinerja extends CreateRecord
{
    protected static string $resource = SasaranKinerjaResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
