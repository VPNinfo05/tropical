<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Cliente extends BaseModel
{
    use HasFactory;
    use LogsActivity;
    protected $guarded = [];
    protected static $logUnguarded = true;
    
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
    public function pedidosPorOrdem(){
        return $this->hasMany(Pedido::class)->orderByRaw("FIELD(status , 'em_andamento', 'recebido', 'confirmar', 'finalizado', 'cancelado') ASC");
    }
    public function funcionario()
    {
        return $this->hasOneThrough(Funcionario::class, User::class);
    }

    protected $filters = [
        'nome',
        'email',
        'cpf',
        'telefone',
        'endereco',
        'numero',
        'bairro',
        'cidade',
        'uf',
        'cep'
    ];
}