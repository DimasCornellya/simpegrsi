<?php
namespace App\Filament\Resources\InsentifBulananResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\InsentifBulanan;

/**
 * @property InsentifBulanan $resource
 */
class InsentifBulananTransformer extends JsonResource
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
