<?php

namespace App\Http\Requests\Adm;

use Illuminate\Foundation\Http\FormRequest;

class StoreLojaRequest extends FormRequest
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
            'nome' => 'required|max:255',
            'cep' => 'required',
            'logradouro' => 'required',
            'numero' => 'nullable',
            'bairro' => 'required',
            'cidade' => 'required',
            'uf' => 'required',
            'horario_inicio' => 'required|date_format:H:i',
            'horario_final' => 'required|date_format:H:i',
            'e_saida_entrega' => 'required|boolean'
        ];
    }
}
