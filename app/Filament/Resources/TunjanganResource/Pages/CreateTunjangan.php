<?php

namespace App\Filament\Resources\TunjanganResource\Pages;

use App\Filament\Resources\TunjanganResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTunjangan extends CreateRecord
{
    protected static string $resource = TunjanganResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
