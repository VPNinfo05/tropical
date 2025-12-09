<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContatoRequest extends FormRequest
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
            'nome'                 => 'required|max:255',
            'email'                => 'required|email',
            'telefone'             => 'required|max:255|regex:/^\(\d{2}\)\s\d{4,5}-\d{4}$/',
            'mensagem'             => 'required',
            //'g-recaptcha-response' => 'required|captcha'
        ];
    }
}
