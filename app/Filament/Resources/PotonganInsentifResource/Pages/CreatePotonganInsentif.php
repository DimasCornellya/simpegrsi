<?php

namespace App\Filament\Resources\PotonganInsentifResource\Pages;

use App\Filament\Resources\PotonganInsentifResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePotonganInsentif extends CreateRecord
{
    protected static string $resource = PotonganInsentifResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
