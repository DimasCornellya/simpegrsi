<?php
namespace App\Filament\Resources\SlipHonorResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\SlipHonorResource;
use App\Filament\Resources\SlipHonorResource\Api\Requests\CreateSlipHonorRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = SlipHonorResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create SlipHonor
     *
     * @param CreateSlipHonorRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateSlipHonorRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}