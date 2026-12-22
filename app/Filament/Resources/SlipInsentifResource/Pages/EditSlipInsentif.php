<?php

namespace App\Filament\Resources\SlipInsentifResource\Pages;

use App\Filament\Resources\SlipInsentifResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSlipInsentif extends EditRecord
{
    protected static string $resource = SlipInsentifResource::class;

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
