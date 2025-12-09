<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Horario extends Model
{
    use HasFactory;
    use LogsActivity;

    const DIAS_DA_SEMANA = [
        0 => 'domingo',
        1 => 'segunda-feira',
        2 => 'terça-feira',
        3 => 'quarta-feira',
        4 => 'quinta-feira',
        5 => 'sexta-feira',
        6 => 'sábado',
    ];

    protected $guarded = [];
    protected static $logUnguarded = true;

    protected $appends = ['nome'];

    public function loja()
    {
        return $this->belongsTo(Loja::class);
    }

    public function getNomeAttribute(){
        return Self::DIAS_DA_SEMANA[$this->dia_da_semana];
    }
}
