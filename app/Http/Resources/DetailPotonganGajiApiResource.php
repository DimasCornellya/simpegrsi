<?php

namespace App\Http\Resources;

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailPotonganGajiApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'nama_potongan' => $this->nama_potongan,
            'jumlah' => $this->jumlah_potongan,
        ];
    }
}