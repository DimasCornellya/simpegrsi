<?php

namespace App\Filament\Resources\JenjangPendidikanResource\Pages;

use App\Filament\Resources\JenjangPendidikanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJenjangPendidikan extends EditRecord
{
    protected static string $resource = JenjangPendidikanResource::class;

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
