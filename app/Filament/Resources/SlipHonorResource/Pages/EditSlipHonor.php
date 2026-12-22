<?php

namespace App\Filament\Resources\SlipHonorResource\Pages;

use App\Filament\Resources\SlipHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSlipHonor extends EditRecord
{
    protected static string $resource = SlipHonorResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
