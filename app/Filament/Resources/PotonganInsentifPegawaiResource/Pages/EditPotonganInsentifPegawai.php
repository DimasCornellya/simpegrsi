<?php

namespace App\Filament\Resources\PotonganInsentifPegawaiResource\Pages;

use App\Filament\Resources\PotonganInsentifPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPotonganInsentifPegawai extends EditRecord
{
    protected static string $resource = PotonganInsentifPegawaiResource::class;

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
