<?php
namespace App\Filament\Resources\InsentifBulananResource\Api\Handlers;

use App\Filament\Resources\InsentifBulananResource;
use App\Filament\Resources\InsentifBulananResource\Api\Requests\InsentifBulananQueryRequest;
use App\Http\Resources\InsentifBulananApiResource;
use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

class DetailHandler extends Handlers {
    public static string | null $uri = '/insentif';

    public static string | null $resource = InsentifBulananResource::class;

    public static function getMethod() {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Data Insentif Bulanan
     *
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     *
     * @bodyParam filter object Opsional. Kumpulan filter untuk data.
     * @bodyParam filter[no_induk] string Opsional. Filter berdasarkan nomor induk pegawai.
     * @bodyParam filter[periode_dari] date Opsional. Filter data dari tanggal.
     * @bodyParam filter[periode_sampai] date Opsional. Filter data sampai tanggal.
     *
     * @apiResourceCollection App\Http\Resources\InsentifBulananApiResource
     */

    public function handler(InsentifBulananQueryRequest $request) {
        $query = QueryBuilder::for(static::getModel())
            ->allowedFilters(static::getModel()::getAllowedFilters())

            ->allowedFields(static::getModel()::getAllowedFields())
            ->allowedIncludes(static::getModel()::getAllowedIncludes())
            ->allowedSorts(static::getModel()::getAllowedSorts())
            ->defaultSort('-periode');

        $results = $query->get();

        return InsentifBulananApiResource::collection($results);
    }
}
