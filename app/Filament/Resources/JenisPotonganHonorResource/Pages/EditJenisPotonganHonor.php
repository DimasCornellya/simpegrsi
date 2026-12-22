<?php

namespace App\Filament\Resources\JenisPotonganHonorResource\Pages;

use App\Filament\Resources\JenisPotonganHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJenisPotonganHonor extends EditRecord
{
    protected static string $resource = JenisPotonganHonorResource::class;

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
