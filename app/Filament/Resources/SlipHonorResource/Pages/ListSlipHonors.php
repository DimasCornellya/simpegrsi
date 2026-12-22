<?php

namespace App\Filament\Resources\SlipHonorResource\Pages;

use App\Filament\Resources\SlipHonorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSlipHonors extends ListRecords
{
    protected static string $resource = SlipHonorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
