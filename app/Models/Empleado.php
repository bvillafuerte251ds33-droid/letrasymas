<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

#[Fillable([
    'user_id',
    'dni',
    'nombres',
    'apellidos',
    'codigo_empleado',
    'cargo',
    'telefono',
    'direccion',
    'activo'
])]
class Empleado extends Model
{
    use HasFactory;

    public const CARGOS = [
        'Atención al cliente',
        'Ventas',
        'Caja',
        'Almacén',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActivos(Builder $consulta): void
    {
        $consulta->where('activo', true);
    }

    public function scopeDeCargo(
        Builder $consulta,
        ?string $cargo
    ): void {
        if ($cargo) {
            $consulta->where('cargo', $cargo);
        }
    }
}