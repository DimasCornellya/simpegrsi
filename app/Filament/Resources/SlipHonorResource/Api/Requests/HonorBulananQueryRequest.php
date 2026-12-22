<?php
namespace App\Filament\Resources\SlipHonorResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HonorBulananQueryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            //Tambahkan pada include : // pegawai,detailSlipHonor,riwayatPotonganHonor
            'include' => 'sometimes|string',
            'filter' => 'sometimes|array',
            'filter.no_induk' => 'sometimes|string|max:255',
            'filter.periode_dari' => 'sometimes|required_with:filter.periode_sampai|date',
            'filter.periode_sampai' => 'sometimes|required_with:filter.periode_dari|date|after_or_equal:filter.periode_dari',
        ];
    }
}