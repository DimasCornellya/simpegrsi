<?php
namespace App\Filament\Resources\PegawaiResource\Api\Handlers;

use App\Filament\Resources\PegawaiResource;
use App\Filament\Resources\PegawaiResource\Api\Transformers\PegawaiTransformer;
use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

class PaginationHandler extends Handlers {
    public static string | null $uri      = '/';
    public static string | null $resource = PegawaiResource::class;

    /**
     * Data Pegawai
     *
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function handler() {
        $query = static::getEloquentQuery();
        $model = static::getModel();

        $query = QueryBuilder::for($query)
            ->allowedFields($model::getAllowedFields() ?? [])
            ->allowedSorts($model::getAllowedSorts() ?? [])
            ->allowedFilters($model::getAllowedFilters() ?? [])
            ->allowedIncludes($model::getAllowedIncludes() ?? [])
            ->paginate(request()->query('per_page'))
            ->appends(request()->query());

        return PegawaiTransformer::collection($query);
    }
}
