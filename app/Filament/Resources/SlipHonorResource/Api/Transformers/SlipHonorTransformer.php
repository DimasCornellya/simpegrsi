<?php
namespace App\Filament\Resources\SlipHonorResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\SlipHonor;

/**
 * @property SlipHonor $resource
 */
class SlipHonorTransformer extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->resource->toArray();
    }
}
