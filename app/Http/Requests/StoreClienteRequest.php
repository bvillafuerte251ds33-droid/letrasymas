<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClienteRequest extends FormRequest
{
    /**
     * Determinar si se autoriza la solicitud.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para registrar un cliente.
     */
    public function rules(): array
    {
        return [
            'dni' => [
                'required',
                'digits:8',
                'unique:clientes,dni',
            ],

            'nombres' => [
                'required',
                'string',
                'max:80',
            ],

            'apellidos' => [
                'required',
                'string',
                'max:80',
            ],

            'telefono' => [
                'nullable',
                'digits:9',
                'starts_with:9',
            ],

            'direccion' => [
                'nullable',
                'string',
                'max:255',
            ],

            'user_id' => [
                'nullable',
                'unique:clientes,user_id',
                Rule::exists('users', 'id')->where('rol', 'cliente'),
            ],
        ];
    }

    /**
     * Mensajes personalizados en español.
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max' => 'El campo :attribute admite hasta :max caracteres.',

            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique' => 'Ya existe un cliente con este DNI.',

            'telefono.digits' => 'El celular debe tener 9 dígitos.',
            'telefono.starts_with' => 'El celular debe empezar con 9.',

            'user_id.unique' => 'Esta cuenta ya está vinculada a otro cliente.',
            'user_id.exists' => 'La cuenta seleccionada no pertenece a un cliente.',
        ];
    }

    /**
     * Nombres personalizados de los campos.
     */
    public function attributes(): array
    {
        return [
            'dni' => 'DNI',
            'nombres' => 'nombres',
            'apellidos' => 'apellidos',
            'telefono' => 'celular',
            'direccion' => 'dirección',
            'user_id' => 'cuenta de usuario',
        ];
    }
}