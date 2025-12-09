<?php 

use Illuminate\Support\Arr;

if (! function_exists('set_selected')) {

function set_selected($field, $value)
{
return $field == $value ? 'selected' : '';
}
}

/**
*
*/
if (! function_exists('set_checked')) {

function set_checked($field, $value)
{
return $field == $value ? 'checked' : '';
}
}

if (! function_exists('get_yes_no')) {

    function get_yes_no(int $key = null)
    {
        $priorityList = [
            1 => 'Sim',
            2 => 'Não',
        ];

        return $key ? $priorityList[$key] : $priorityList;
    }
}

?>