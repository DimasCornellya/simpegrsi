<?php
namespace App\Filament\Resources\PegawaiResource\Api\Transformers;

use App\Models\Pegawai;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Pegawai $resource
 */
class PegawaiTransformer extends JsonResource {

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request) {
        $this->resource->loadMissing($request->get('include', []));

        return [
            'no_induk'       => $this->no_induk,
            'nik'            => $this->nik,
            'nama_lengkap'   => $this->nama_lengkap,
            'jenis_kelamin'  => $this->jk,
            'telepon'        => $this->telepon,
            'email'          => $this->email,
            'jabatan'        => [
                'id'   => $this->jabatan_pdf?->id_jabatan,
                'nama' => $this->jabatan_pdf?->nama_jabatan,
            ],
            'ruangan'        => [
                'id'   => $this->ruangan_pdf?->id_ruangan,
                'nama' => $this->ruangan_pdf?->nama_ruangan,
            ],
            'status_pegawai' => [
                'id'   => $this->status_pegawai_pdf?->id_status_pegawai,
                'nama' => $this->status_pegawai_pdf?->nama_status_pegawai,
            ],
            'profesi'        => [
                'id'   => $this->profesi_pdf?->id_profesi,
                'nama' => $this->profesi_pdf?->nama_profesi,
            ],
            'jenjang_pendidikan' => [
                'id'   => $this->jenjangPendidikan_pdf?->id_jenjang_pendidikan,
                'nama' => $this->jenjangPendidikan_pdf?->nama_jenjang_pendidikan,
            ],
        ];
    }
}
