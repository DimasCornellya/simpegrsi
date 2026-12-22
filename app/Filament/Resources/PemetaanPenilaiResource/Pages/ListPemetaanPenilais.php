<?php

namespace App\Filament\Resources\PemetaanPenilaiResource\Pages;

use App\Filament\Resources\PemetaanPenilaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPemetaanPenilais extends ListRecords
{
    protected static string $resource = PemetaanPenilaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
