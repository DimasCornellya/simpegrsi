<?php

namespace App\Filament\Resources\JenisHonorResource\Pages;

use App\Filament\Resources\JenisHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJenisHonor extends EditRecord
{
    protected static string $resource = JenisHonorResource::class;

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
