<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Carbon\Carbon;

class Pedido extends Model
{
    const STATUS = [
        'em_andamento' => 'Em Andamento',
        'confirmar'    => 'Pedido a Confirmar',
        'recebido'     => 'Pedido Recebido',
        'em_entrega'   => 'Saiu para entrega',
        'retirado'     => 'Pedido Retirado',
        'cancelado'    => 'Cancelado',
        'finalizado'   => 'Finalizado',
    ];

    use HasFactory;
    use LogsActivity;
    protected $guarded = [];
    protected static $logUnguarded = true;


    public function isClosed()
    {
        return $this->data_finalizado > now();
    }
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    public function endereco()
    {
        return $this->belongsTo(Endereco::class);
    }
    public function pedidoitems()
    {
        return $this->hasMany(Pedidoitem::class);
    }
    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class);
    }

    public function data_pedido_display()
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $this->data_pedido)->format('d/m/Y H:i');
    }
    public function data_prev_entrega_display()
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $this->data_prev_entrega)->format('d/m/Y');
    }
}
