<?php

namespace App\Filament\Resources\JenisHonorResource\Pages;

use App\Filament\Resources\JenisHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateJenisHonor extends CreateRecord
{
    protected static string $resource = JenisHonorResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
