<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Operadora extends Model
{
    protected $fillable = [
        'nombre',
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }

    public function entradasSaldo(): HasMany
    {
        return $this->hasMany(EntradaSaldo::class);
    }
}
