<?php
namespace App\Filament\Resources\SlipHonorResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\SlipHonorResource;
use App\Filament\Resources\SlipHonorResource\Api\Requests\UpdateSlipHonorRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = SlipHonorResource::class;

    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update SlipHonor
     *
     * @param UpdateSlipHonorRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateSlipHonorRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}