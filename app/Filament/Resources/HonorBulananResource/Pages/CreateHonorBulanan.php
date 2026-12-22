<?php

namespace App\Filament\Resources\HonorBulananResource\Pages;

use App\Filament\Resources\HonorBulananResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHonorBulanan extends CreateRecord
{
    protected static string $resource = HonorBulananResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
