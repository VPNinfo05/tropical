<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnderecoRequest extends FormRequest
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
            'logradouro' => 'required|max:255',
            'complemento' => 'nullable|max:255',
            'referencia' => 'nullable',
            'cep' =>  'numeric|digits:8',
            'numero' => 'required|max:255',
            'bairro' => 'required|max:255',
            'cidade' => 'required|max:255',
            'uf' => 'required|max:255',
            // Contato do cliente
            'telefone' => 'sometimes|nullable|max:255|telefone_com_ddd',
            'celular' => 'sometimes|nullable|max:255|celular_com_ddd'
        ];
    }
}
