<?php

namespace App\Filament\Resources\PotonganInsentifResource\Pages;

use App\Filament\Resources\PotonganInsentifResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPotonganInsentif extends EditRecord
{
    protected static string $resource = PotonganInsentifResource::class;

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
