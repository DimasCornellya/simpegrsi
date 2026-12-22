<?php

namespace App\Filament\Resources\GajiBulananResource\Api\Handlers;

use App\Filament\Resources\GajiBulananResource;
use App\Filament\Resources\GajiBulananResource\Api\Requests\GajiBulananQueryRequest;
use App\Http\Resources\GajiBulananApiResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/gaji';
    public static string | null $resource = GajiBulananResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel()
    {
        return static::$resource::getModel();
    }

    /**
     * Data Gaji Bulanan 
     *
     * @bodyParam filter object Opsional. Kumpulan filter untuk data.
     * @bodyParam filter[no_induk] string Opsional. Filter berdasarkan nomor induk pegawai.
     * @bodyParam filter[periode_dari] date Opsional. Filter data dari tanggal.
     * @bodyParam filter[periode_sampai] date Opsional. Filter data sampai tanggal.
     * @bodyParam include string Opsional. Sertakan relasi data (pegawai,detailPotongan,riwayatTunjangan).
     *
     * @apiResourceCollection App\Http\Resources\GajiBulananApiResource
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */

    public function handler(GajiBulananQueryRequest $request)
    {
        $query = QueryBuilder::for(static::getModel())
            ->allowedFilters(static::getModel()::getAllowedFilters())
            ->allowedFields(static::getModel()::getAllowedFields())
            ->allowedIncludes(static::getModel()::getAllowedIncludes())
            ->allowedSorts(static::getModel()::getAllowedSorts())
            ->defaultSort('-periode');

        $results = $query->get();

        return GajiBulananApiResource::collection($results);
    }
}