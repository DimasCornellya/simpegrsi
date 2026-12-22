<?php
namespace App\Filament\Resources\InsentifBulananResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InsentifBulananQueryRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            //Tambahkan pada include : pegawai,riwayatPotonganInsentif
            'include' => 'sometimes|string',
            'filter' => 'sometimes|array',
            'filter.no_induk'       => 'sometimes|string',
            'filter.periode_dari'   => 'sometimes|required|date',
            'filter.periode_sampai' => 'sometimes|required|date|after_or_equal:filter.periode_dari',
        ];
    }
}