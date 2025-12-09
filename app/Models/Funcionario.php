<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Funcionario extends Model
{
    use HasFactory;
    use LogsActivity;
    protected $guarded = [];
    protected static $logUnguarded = true;
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function loja()
    {
        return $this->belongsTo(Loja::class);
    }
}
