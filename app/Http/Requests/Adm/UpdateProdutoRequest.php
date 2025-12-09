<?php

namespace App\Http\Requests\Adm;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProdutoRequest extends FormRequest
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
            "produto.nome" => "required",
            "produto.descricao" => "nullable",
            "produto.preco" => "required",
            "produto.e_destaque" => "required",
            "produto.categoria_id" => "required",
            "produto.status" => "required",
        ];
    }
}