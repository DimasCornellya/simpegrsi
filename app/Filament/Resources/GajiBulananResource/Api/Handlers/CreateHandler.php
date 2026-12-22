<?php
namespace App\Filament\Resources\GajiBulananResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\GajiBulananResource;
use App\Filament\Resources\GajiBulananResource\Api\Requests\CreateGajiBulananRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = GajiBulananResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create GajiBulanan
     *
     * @param CreateGajiBulananRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateGajiBulananRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}