<?php
namespace App\Filament\Resources\InsentifBulananResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\InsentifBulananResource;
use Illuminate\Routing\Router;


class InsentifBulananApiService extends ApiService
{
    protected static string | null $resource = InsentifBulananResource::class;

    public static function handlers() : array
    {
        return [
            // Handlers\CreateHandler::class,
            // Handlers\UpdateHandler::class,
            // Handlers\DeleteHandler::class,
            // Handlers\PaginationHandler::class,
            Handlers\DetailHandler::class,
        ];
    }
}
