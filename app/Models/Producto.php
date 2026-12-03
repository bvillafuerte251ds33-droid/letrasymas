<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nombre',
    'descripcion',
    'categoria',
    'precio',
    'stock',
    'imagen',
    'activo'
])]
class Producto extends Model
{
    public function detallesPedido(): HasMany
    {
        return $this->hasMany(DetallePedido::class);
    }
}
