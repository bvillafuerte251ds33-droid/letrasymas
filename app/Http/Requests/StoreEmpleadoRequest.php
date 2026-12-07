<?php

namespace App\Http\Requests;


use App\Models\Empleado;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dni' => [
                'required',
                'digits:8',
                'unique:empleados,dni',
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

            'codigo_empleado' => [
                'required',
                'digits_between:4,6',
                'unique:empleados,codigo_empleado',
            ],

            'cargo' => [
                'required',
                Rule::in(Empleado::CARGOS),
            ],

            'telefono' => [
                'nullable',
                'digits:9',
                'regex:/^9/',
            ],

            'direccion' => [
                'nullable',
                'string',
                'max:255',
            ],

            'user_id' => [
                'nullable',
                'unique:empleados,user_id',
                Rule::exists('users', 'id')->where('rol', 'empleado'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute admite hasta :max caracteres.',

            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique' => 'Ya existe un empleado con este DNI.',

            'codigo_empleado.digits_between' =>
                'El código de empleado debe tener de 4 a 6 dígitos.',
            'codigo_empleado.unique' =>
                'Este código de empleado ya está registrado.',

            'cargo.in' => 'Seleccione un cargo válido de la lista.',

            'telefono.digits' => 'El teléfono debe tener exactamente 9 dígitos.',
            'telefono.regex' => 'El teléfono debe comenzar con 9.',

            'user_id.exists' => 'La cuenta elegida no pertenece a un empleado.',
            'user_id.unique' => 'Esa cuenta ya está vinculada a otro empleado.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni' => 'DNI',
            'nombres' => 'nombres',
            'apellidos' => 'apellidos',
            'codigo_empleado' => 'código de empleado',
            'cargo' => 'cargo',
            'telefono' => 'teléfono',
            'direccion' => 'dirección',
            'user_id' => 'cuenta de usuario',
        ];
    }
}