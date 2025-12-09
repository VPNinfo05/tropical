<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstoqueEsteira extends Model
{
    use HasFactory;

    protected $fillable = [
        'hostname',
        'nome',
        'local',
    ];

    /**
     * Get all of the estoquePeriodo for the EstoqueEsteira
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function estoquePeriodo(): HasMany
    {
        return $this->hasMany(EstoquePeriodo::class);
    }
}
