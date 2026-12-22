<?php

namespace App\Filament\Resources\PotonganPegawaiResource\Pages;

use App\Filament\Resources\PotonganPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPotonganPegawai extends EditRecord
{
    protected static string $resource = PotonganPegawaiResource::class;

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
