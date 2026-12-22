<?php

namespace App\Filament\Resources\PegawaiResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePegawaiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'no_induk' => 'required|string',
			'nik' => 'required|string',
			'nama_lengkap' => 'required|string',
			'jk' => 'required',
			'kab_lahir' => 'required|string',
			'tgl_lahir' => 'required|date',
			'agama' => 'required|integer',
			'status_pernikahan' => 'required',
			'alamat' => 'required|string',
			'kode_pos' => 'required|string',
			'telepon' => 'required|string',
			'email' => 'required|string',
			'npwp' => 'required|string',
			'id_jenjang_pendidikan' => 'required|string',
			'pend_terakhir' => 'required|string',
			'id_jabatan' => 'required|integer',
			'pasfoto' => 'required|string',
			'tmt' => 'required|date',
			'status_pegawai' => 'required|integer',
			'id_ruangan' => 'required|integer',
			'deleted_at' => 'required'
		];
    }
}
