<?php
namespace App\Filament\Resources\GajiBulananResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\GajiBulananResource;
use App\Filament\Resources\GajiBulananResource\Api\Requests\UpdateGajiBulananRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = GajiBulananResource::class;

    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update GajiBulanan
     *
     * @param UpdateGajiBulananRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateGajiBulananRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}