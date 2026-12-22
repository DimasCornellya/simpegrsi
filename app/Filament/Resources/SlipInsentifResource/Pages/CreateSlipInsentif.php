<?php

namespace App\Filament\Resources\SlipInsentifResource\Pages;

use App\Filament\Resources\SlipInsentifResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSlipInsentif extends CreateRecord
{
    protected static string $resource = SlipInsentifResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
