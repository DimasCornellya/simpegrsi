<?php

namespace App\Filament\Resources\PotonganHonorPegawaiResource\Pages;

use App\Filament\Resources\PotonganHonorPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPotonganHonorPegawai extends EditRecord
{
    protected static string $resource = PotonganHonorPegawaiResource::class;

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
