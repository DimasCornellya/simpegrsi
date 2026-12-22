<?php

namespace App\Filament\Resources\KategoriBerkasResource\Pages;

use App\Filament\Resources\KategoriBerkasResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateKategoriBerkas extends CreateRecord
{
    protected static string $resource = KategoriBerkasResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
