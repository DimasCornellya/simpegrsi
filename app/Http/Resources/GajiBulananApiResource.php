<?php
namespace App\Http\Resources;

use App\Http\Resources\DetailPotonganGajiApiResource;
use App\Http\Resources\RiwayatTunjanganGajiApiResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GajiBulananApiResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {
        return [
            'id_gaji_bulanan'   => $this->id_gaji_bulanan,
            'no_induk'          => $this->no_induk,
            'periode'           => $this->periode,
            'gaji_pokok'        => $this->gaji_pokok,
            'total_tunjangan'   => $this->total_tunjangan,
            'total_pendapatan'  => $this->total_pendapatan,
            'total_potongan'    => $this->total_potongan,
            'sisa_gaji'         => $this->sisa_gaji,
            'pegawai'           => new PegawaiApiResource($this->whenLoaded('pegawai')),
            'riwayat_tunjangan' => RiwayatTunjanganGajiApiResource::collection($this->whenLoaded('riwayatTunjangan')),
            'detail_potongan'   => DetailPotonganGajiApiResource::collection($this->whenLoaded('detailPotongan')),
        ];
    }
}