<?php

namespace App\Http\Requests\Adm;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdutoRequest extends FormRequest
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
            //Imagem
            "foto" => "nullable|image",
            // Produto
            "nome" => "required|max:255",
            "descricao" => "nullable|max:255",
            "preco" => "required|numeric",
            "e_destaque" => "required|boolean",
            "categoria_id" => "required|exists:categorias,id",
            "status" => "required|boolean",
            'ordem'     =>  'required|min:0',
        ];
    }
}