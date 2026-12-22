<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RiwayatTunjanganGajiApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'nama_tunjangan' => $this->nama_tunjangan,
            'jumlah' => $this->jumlah_tunjangan,
        ];
    }
}