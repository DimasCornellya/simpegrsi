<?php

namespace App\Filament\Resources\GajiBulananResource\Pages;

use App\Filament\Resources\GajiBulananResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateGajiBulanan extends CreateRecord
{
    protected static string $resource = GajiBulananResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
