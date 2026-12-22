<?php

namespace App\Filament\Resources\InsentifBulananResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInsentifBulananRequest extends FormRequest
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
			'no_induk' => 'required',
			'periode' => 'required|date',
			'jumlah_insentif_bruto' => 'required',
			'total_potongan_insentif' => 'required',
			'jumlah_insentif_netto' => 'required',
			'status' => 'required',
			'deleted_at' => 'required'
		];
    }
}
