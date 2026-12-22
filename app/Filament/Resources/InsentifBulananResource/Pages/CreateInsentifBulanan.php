<?php

namespace App\Filament\Resources\InsentifBulananResource\Pages;

use App\Filament\Resources\InsentifBulananResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInsentifBulanan extends CreateRecord
{
    protected static string $resource = InsentifBulananResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
