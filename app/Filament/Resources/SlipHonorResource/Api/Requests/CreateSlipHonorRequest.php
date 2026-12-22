<?php

namespace App\Filament\Resources\SlipHonorResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSlipHonorRequest extends FormRequest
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
			'id_slip_honor' => 'required',
			'no_induk' => 'required',
			'periode' => 'required|date',
			'total_honor_bruto' => 'required',
			'total_potongan_honor' => 'required',
			'total_honor_netto' => 'required',
			'deleted_at' => 'required'
		];
    }
}
