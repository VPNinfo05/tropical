<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHorarioRequest extends FormRequest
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
            'status.*'      => ['required', 'boolean'],
            'hora_inicio.*' => ['nullable', 'date_format:H:i'],
            'hora_final.*'  => ['nullable', 'date_format:H:i', 'different:hora_inicio.*'],
        ];
    }

    public function messages()
    {
        return [
            'hora_final.*.different' => "Os horários de início e término não podem ser iguais",
        ];
    }
}
