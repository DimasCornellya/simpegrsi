<?php

namespace App\Filament\Resources\PotonganInsentifPegawaiResource\Pages;

use App\Filament\Resources\PotonganInsentifPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePotonganInsentifPegawai extends CreateRecord
{
    protected static string $resource = PotonganInsentifPegawaiResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
