<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateClienteRequest extends StoreClienteRequest
{
    /**
     * Reglas de validación para actualizar un cliente.
     */
    public function rules(): array
    {
        $reglas = parent::rules();

        $cliente = $this->route('cliente');

        $id = $cliente instanceof \App\Models\Cliente
            ? $cliente->id
            : $cliente;

        $reglas['dni'] = [
            'required',
            'digits:8',
            Rule::unique('clientes', 'dni')->ignore($id),
        ];

        $reglas['user_id'] = [
            'nullable',
            Rule::unique('clientes', 'user_id')->ignore($id),
            Rule::exists('users', 'id')->where('rol', 'cliente'),
        ];

        return $reglas;
    }
}