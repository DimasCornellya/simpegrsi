<?php
namespace App\Filament\Resources\PegawaiResource\Api\Handlers;

use App\Filament\Resources\PegawaiResource;
use App\Filament\Resources\PegawaiResource\Api\Transformers\PegawaiTransformer;
use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

class DetailHandler extends Handlers {
    public static string | null $uri      = '/{id}';
    public static string | null $resource = PegawaiResource::class;

    /**
     * Lihat Detail Pegawai
     *
     * @param Request $request
     * @return PegawaiTransformer
     */
    public function handler(Request $request) {
        $id    = $request->route('id');
        $model = static::getModel();
        $query = static::getEloquentQuery();

        $query = QueryBuilder::for(
            $query->where('no_induk', $id)
        )
            ->allowedIncludes($model::getAllowedIncludes() ?? [])
            ->first();

        if (! $query) {
            return static::sendNotFoundResponse();
        }

        return new PegawaiTransformer($query);
    }
}
