<?php

namespace App\Filament\Resources\HonorBulananResource\Pages;

use App\Filament\Resources\HonorBulananResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHonorBulanan extends EditRecord
{
    protected static string $resource = HonorBulananResource::class;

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
