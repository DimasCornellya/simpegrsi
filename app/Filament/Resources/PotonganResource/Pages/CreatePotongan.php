<?php

namespace App\Filament\Resources\PotonganResource\Pages;

use App\Filament\Resources\PotonganResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePotongan extends CreateRecord
{
    protected static string $resource = PotonganResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
