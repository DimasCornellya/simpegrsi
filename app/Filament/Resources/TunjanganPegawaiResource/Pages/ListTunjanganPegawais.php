<?php

namespace App\Filament\Resources\TunjanganPegawaiResource\Pages;

use App\Filament\Resources\TunjanganPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTunjanganPegawais extends ListRecords
{
    protected static string $resource = TunjanganPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
