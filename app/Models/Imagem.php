<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Imagem extends Model
{
    use HasFactory;
    use LogsActivity;
    protected $guarded = [];
    protected static $logUnguarded = true;
    
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}
