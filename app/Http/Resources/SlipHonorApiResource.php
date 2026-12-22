<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SlipHonorApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_slip_honor' => $this->id_slip_honor,
            'periode' => $this->periode,
            'total_honor_bruto' => $this->total_honor_bruto,
            'total_potongan_honor' => $this->total_potongan_honor,
            'total_honor_netto' => $this->total_honor_netto,
            'pegawai' => new PegawaiApiResource($this->whenLoaded('pegawai')),
            'detail_honor' => DetailSlipHonorApiResource::collection($this->whenLoaded('detailSlipHonor')),
            'detail_potongan' => RiwayatPotonganHonorApiResource::collection($this->whenLoaded('riwayatPotonganHonor')),
        ];
    }
}