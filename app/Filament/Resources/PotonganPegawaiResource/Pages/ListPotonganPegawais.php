<?php

namespace App\Filament\Resources\PotonganPegawaiResource\Pages;

use App\Filament\Resources\PotonganPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPotonganPegawais extends ListRecords
{
    protected static string $resource = PotonganPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
