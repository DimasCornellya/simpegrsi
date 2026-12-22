<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailSlipHonorApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'nama_jenis_honor' => $this->nama_jenis_honor,
            'jumlah' => $this->jumlah_bruto,
        ];
    }
}