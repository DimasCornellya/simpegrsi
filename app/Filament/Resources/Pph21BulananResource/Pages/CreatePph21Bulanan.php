<?php

namespace App\Filament\Resources\Pph21BulananResource\Pages;

use App\Filament\Resources\Pph21BulananResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePph21Bulanan extends CreateRecord
{
    protected static string $resource = Pph21BulananResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
