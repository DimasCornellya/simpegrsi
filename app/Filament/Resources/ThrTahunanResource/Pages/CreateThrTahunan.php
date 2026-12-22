<?php

namespace App\Filament\Resources\ThrTahunanResource\Pages;

use App\Filament\Resources\ThrTahunanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateThrTahunan extends CreateRecord
{
    protected static string $resource = ThrTahunanResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
