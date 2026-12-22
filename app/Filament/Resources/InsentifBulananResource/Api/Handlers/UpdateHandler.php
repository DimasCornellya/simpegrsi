<?php
namespace App\Filament\Resources\InsentifBulananResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\InsentifBulananResource;
use App\Filament\Resources\InsentifBulananResource\Api\Requests\UpdateInsentifBulananRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = InsentifBulananResource::class;

    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update InsentifBulanan
     *
     * @param UpdateInsentifBulananRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateInsentifBulananRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}