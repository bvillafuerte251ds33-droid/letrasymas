<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'rol'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Roles disponibles en LETRAS & MÁS.
     */
    public const ROLES = [
        'administrador',
        'empleado',
        'cliente',
    ];

    /**
     * Conversiones de atributos.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relación con la ficha de cliente.
     */
    public function cliente(): HasOne
    {
        return $this->hasOne(Cliente::class);
    }

    /**
     * Relación con la ficha de empleado.
     */
    public function empleado(): HasOne
    {
        return $this->hasOne(Empleado::class);
    }

    /**
     * Comprobar si es administrador.
     */
    public function esAdministrador(): bool
    {
        return $this->rol === 'administrador';
    }

    /**
     * Comprobar si es empleado.
     */
    public function esEmpleado(): bool
    {
        return $this->rol === 'empleado';
    }

    /**
     * Comprobar si es cliente.
     */
    public function esCliente(): bool
    {
        return $this->rol === 'cliente';
    }

    /**
     * Comprobar si tiene alguno de los roles indicados.
     */
    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol, $roles, true);
    }
}