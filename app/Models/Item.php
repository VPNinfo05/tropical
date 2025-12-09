<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Item extends Model
{
    use HasFactory;
    use LogsActivity;
    protected $guarded = [];
    protected static $logUnguarded = true;
    protected $casts = [
        "status" => "integer"
    ];

    public function elemento()
    {
        return $this->belongsTo(Elemento::class);
    }
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
    public function pedidoitems()
    {
        return $this->hasMany(Pedidoitem::class);
    }
}
