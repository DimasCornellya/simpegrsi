<?php

namespace App\Filament\Resources\SlipHonorResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\SlipHonorResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\SlipHonorResource\Api\Transformers\SlipHonorTransformer;

use App\Filament\Resources\SlipHonorResource\Api\Requests\HonorBulananQueryRequest;
use App\Http\Resources\SlipHonorApiResource;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/honor';
    public static string | null $resource = SlipHonorResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel()
    {
        return static::$resource::getModel();
    }

    /**
     * Data Honor Bulanan
     *
     * @param Request $request
     * @return SlipHonorTransformer
     */

    public function handler(HonorBulananQueryRequest $request)
    {
        $query = QueryBuilder::for(static::getModel())
            ->allowedFilters(static::getModel()::getAllowedFilters())
            ->allowedFields(static::getModel()::getAllowedFields())
            ->allowedIncludes(static::getModel()::getAllowedIncludes())
            ->allowedSorts(static::getModel()::getAllowedSorts())
            ->defaultSort('-periode');

        $results = $query->get();

        return SlipHonorApiResource::collection($results);
    }
}
