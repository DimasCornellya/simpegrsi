<?php
namespace App\Filament\Resources\InsentifBulananResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\InsentifBulananResource;
use App\Filament\Resources\InsentifBulananResource\Api\Requests\CreateInsentifBulananRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = InsentifBulananResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create InsentifBulanan
     *
     * @param CreateInsentifBulananRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateInsentifBulananRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}