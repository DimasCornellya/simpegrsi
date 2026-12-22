<?php

namespace App\Filament\Resources\PemetaanPenilaiResource\Pages;

use App\Filament\Resources\PemetaanPenilaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPemetaanPenilai extends EditRecord
{
    protected static string $resource = PemetaanPenilaiResource::class;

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
