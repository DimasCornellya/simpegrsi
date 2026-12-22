<?php

namespace App\Filament\Resources\Pph21BulananResource\Pages;

use App\Filament\Resources\Pph21BulananResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPph21Bulanan extends EditRecord
{
    protected static string $resource = Pph21BulananResource::class;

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
