<?php

namespace App\Filament\Resources\GajiPokokResource\Pages;

use App\Filament\Resources\GajiPokokResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateGajiPokok extends CreateRecord
{
    protected static string $resource = GajiPokokResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
