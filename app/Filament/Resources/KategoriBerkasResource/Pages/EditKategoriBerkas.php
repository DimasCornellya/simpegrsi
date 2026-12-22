<?php

namespace App\Filament\Resources\KategoriBerkasResource\Pages;

use App\Filament\Resources\KategoriBerkasResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKategoriBerkas extends EditRecord
{
    protected static string $resource = KategoriBerkasResource::class;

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
