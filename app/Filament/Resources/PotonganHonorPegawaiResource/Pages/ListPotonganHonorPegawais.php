<?php

namespace App\Filament\Resources\PotonganHonorPegawaiResource\Pages;

use App\Filament\Resources\PotonganHonorPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPotonganHonorPegawais extends ListRecords
{
    protected static string $resource = PotonganHonorPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
