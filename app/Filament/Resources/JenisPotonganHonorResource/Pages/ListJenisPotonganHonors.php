<?php

namespace App\Filament\Resources\JenisPotonganHonorResource\Pages;

use App\Filament\Resources\JenisPotonganHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisPotonganHonors extends ListRecords
{
    protected static string $resource = JenisPotonganHonorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
