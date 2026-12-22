<?php

namespace App\Filament\Resources\ProfesiResource\Pages;

use App\Filament\Resources\ProfesiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProfesi extends CreateRecord
{
    protected static string $resource = ProfesiResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
