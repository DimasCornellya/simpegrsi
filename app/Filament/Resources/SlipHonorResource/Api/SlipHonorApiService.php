<?php
namespace App\Filament\Resources\SlipHonorResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\SlipHonorResource;
use Illuminate\Routing\Router;


class SlipHonorApiService extends ApiService
{
    protected static string | null $resource = SlipHonorResource::class;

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
