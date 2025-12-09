<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Item;

class NovoElemento implements Rule
{
    public $produto_id;
    public $item_id;

    public function __construct($produto_id, $item_id = null)
    {
        $this->produto_id = $produto_id;
        $this->item_id = $item_id;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // Busca todos os items com o id do produto que possuem o elemento, se não achar nenhum, retorna true. (Último where faz exceção do item para update)
        $item = Item::where('produto_id', $this->produto_id)->where('elemento_id', $value)->where('id', '!=', $this->item_id)->first();
        if($item == null){
            return true;
        }
        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'O elemento escolhido já está em uso para este produto.';
    }
}
