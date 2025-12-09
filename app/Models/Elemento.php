<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Elemento extends BaseModel
{
    use HasFactory;
    use LogsActivity;
    protected $guarded = [];
    protected static $logUnguarded = true;
    
    public function tipoElemento()
    {
        return $this->belongsTo(Tipoelemento::class);
    }
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}