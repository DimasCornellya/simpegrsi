<?php

namespace App\Filament\Resources\GajiBulananResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateGajiBulananRequest extends FormRequest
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
			'id_gaji_bulanan' => 'required',
			'no_induk' => 'required',
			'periode' => 'required|date',
			'gaji_pokok' => 'required',
			'total_tunjangan' => 'required',
			'total_pendapatan' => 'required',
			'total_potongan' => 'required',
			'sisa_gaji' => 'required',
			'deleted_at' => 'required'
		];
    }
}
