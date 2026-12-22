<?php

namespace App\Filament\Resources\PotonganInsentifResource\Pages;

use App\Filament\Resources\PotonganInsentifResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPotonganInsentifs extends ListRecords
{
    protected static string $resource = PotonganInsentifResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
