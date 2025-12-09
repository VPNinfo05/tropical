<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Pagamento extends Model
{
    use HasFactory;
    use LogsActivity;
    protected $guarded = [];
    protected static $logUnguarded = true;
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
    public function tipopagamento()
    {
        return $this->belongsTo(Tipopagamento::class);
    }
}
