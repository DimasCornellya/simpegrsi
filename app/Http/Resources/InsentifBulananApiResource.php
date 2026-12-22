<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InsentifBulananApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'no_induk' => $this->no_induk,
            'periode' => $this->periode,
            'status' => $this->status,
            'jumlah_insentif_bruto' => $this->jumlah_insentif_bruto,
            'total_potongan_insentif' => $this->total_potongan_insentif,
            'jumlah_insentif_netto' => $this->jumlah_insentif_netto,
            'pegawai' => $this->whenLoaded('pegawai', function () {
                return [
                    'no_induk' => $this->pegawai->no_induk,
                    'nama_lengkap' => $this->pegawai->nama_lengkap,
                ];
            }),
            'riwayat_potongan_insentif' => RiwayatPotonganInsentifApiResource::collection($this->whenLoaded('riwayatPotonganInsentif')),
        ];
    }
}