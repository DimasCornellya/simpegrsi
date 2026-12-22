<?php
namespace App\Filament\Resources\GajiBulananResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\GajiBulananResource;
use Illuminate\Routing\Router;


class GajiBulananApiService extends ApiService
{
    protected static string | null $resource = GajiBulananResource::class;

    public static function handlers() : array
    {
        return [
            // Handlers\CreateHandler::class,
            // Handlers\UpdateHandler::class,
            // Handlers\DeleteHandler::class,
            // Handlers\PaginationHandler::class,
            Handlers\DetailHandler::class
        ];

    }
}
