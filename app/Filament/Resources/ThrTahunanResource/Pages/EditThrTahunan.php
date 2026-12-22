<?php

namespace App\Filament\Resources\ThrTahunanResource\Pages;

use App\Filament\Resources\ThrTahunanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditThrTahunan extends EditRecord
{
    protected static string $resource = ThrTahunanResource::class;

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
