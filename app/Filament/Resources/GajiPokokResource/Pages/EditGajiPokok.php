<?php

namespace App\Filament\Resources\GajiPokokResource\Pages;

use App\Filament\Resources\GajiPokokResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGajiPokok extends EditRecord
{
    protected static string $resource = GajiPokokResource::class;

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
