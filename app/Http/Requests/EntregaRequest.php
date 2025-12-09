<?php

namespace App\Http\Requests;

use Auth;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class EntregaRequest extends FormRequest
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
            'endereco' => [ 
                'required', 
                Rule::exists('enderecos', 'id')->where(function ($query) {
                    $query->where('user_id', Auth::user()->id)->where('status', 1);
                })
            ]
        ];
    }
}
