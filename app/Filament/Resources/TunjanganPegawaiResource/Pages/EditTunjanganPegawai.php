<?php

namespace App\Filament\Resources\TunjanganPegawaiResource\Pages;

use App\Filament\Resources\TunjanganPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTunjanganPegawai extends EditRecord
{
    protected static string $resource = TunjanganPegawaiResource::class;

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
