<?php

namespace App\Filament\Resources\JenisPotonganHonorResource\Pages;

use App\Filament\Resources\JenisPotonganHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateJenisPotonganHonor extends CreateRecord
{
    protected static string $resource = JenisPotonganHonorResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
