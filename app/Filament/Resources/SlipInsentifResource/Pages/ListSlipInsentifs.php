<?php

namespace App\Filament\Resources\SlipInsentifResource\Pages;

use App\Filament\Resources\SlipInsentifResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSlipInsentifs extends ListRecords
{
    protected static string $resource = SlipInsentifResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
