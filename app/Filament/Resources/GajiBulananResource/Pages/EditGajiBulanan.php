<?php

namespace App\Filament\Resources\GajiBulananResource\Pages;

use App\Filament\Resources\GajiBulananResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGajiBulanan extends EditRecord
{
    protected static string $resource = GajiBulananResource::class;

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
