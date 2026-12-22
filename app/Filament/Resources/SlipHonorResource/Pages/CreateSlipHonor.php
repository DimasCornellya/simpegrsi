<?php

namespace App\Filament\Resources\SlipHonorResource\Pages;

use App\Filament\Resources\SlipHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSlipHonor extends CreateRecord
{
    protected static string $resource = SlipHonorResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
