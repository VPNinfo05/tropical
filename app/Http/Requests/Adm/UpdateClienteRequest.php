<?php

namespace App\Http\Requests\Adm;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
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
            'email' => 'required|email|max:255|unique:users,email,'.$this->cliente->user->id,
            'senha' => 'nullable|min:8|confirmed',
            'telefone' => 'nullable|max:255',
            'celular' => 'nullable|max:255',
            'e_grupo_deposito' => 'required|boolean',
            'e_cliente_vip' => 'required|boolean',
            'status' => 'required|boolean',
        ];
    }
}
