<?php

namespace App\Filament\Resources\GajiPokokResource\Pages;

use App\Filament\Resources\GajiPokokResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGajiPokoks extends ListRecords
{
    protected static string $resource = GajiPokokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
