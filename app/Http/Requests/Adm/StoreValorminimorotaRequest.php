<?php

namespace App\Http\Requests\Adm;

use Illuminate\Foundation\Http\FormRequest;

class StoreValorminimorotaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'km_inicio' => 'required|numeric|min:0',
            'km_final' => 'required|numeric|min:0|gte:km_inicio',
            'valor_minimo' => 'required|numeric|min:0'
        ];
    }
}
