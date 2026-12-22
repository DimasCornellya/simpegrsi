<?php

namespace App\Filament\Resources\PotonganInsentifPegawaiResource\Pages;

use App\Filament\Resources\PotonganInsentifPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPotonganInsentifPegawais extends ListRecords
{
    protected static string $resource = PotonganInsentifPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
