<?php

namespace App\Filament\Resources\InsentifBulananResource\Pages;

use App\Filament\Resources\InsentifBulananResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInsentifBulanan extends EditRecord
{
    protected static string $resource = InsentifBulananResource::class;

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
