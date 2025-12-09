<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class BaseModel extends Model
{    
    
    protected $filters = [];

    public function scopeActives($query)
    {
        return $query->whereStatus(1);
    }

    public function scopeSearch($query)
    {
        return $query->whereLike($this->filters, request()->search);
    }
}