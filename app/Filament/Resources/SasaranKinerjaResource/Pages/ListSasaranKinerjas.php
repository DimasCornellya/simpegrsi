<?php

namespace App\Filament\Resources\SasaranKinerjaResource\Pages;

use App\Filament\Resources\SasaranKinerjaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSasaranKinerjas extends ListRecords
{
    protected static string $resource = SasaranKinerjaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
