<?php

namespace App\Filament\Resources\JenisHonorResource\Pages;

use App\Filament\Resources\JenisHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisHonors extends ListRecords
{
    protected static string $resource = JenisHonorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
