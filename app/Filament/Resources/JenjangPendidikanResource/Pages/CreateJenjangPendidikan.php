<?php

namespace App\Filament\Resources\JenjangPendidikanResource\Pages;

use App\Filament\Resources\JenjangPendidikanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateJenjangPendidikan extends CreateRecord
{
    protected static string $resource = JenjangPendidikanResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
