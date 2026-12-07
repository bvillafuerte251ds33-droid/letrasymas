<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateEmpleadoRequest extends StoreEmpleadoRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $id = $this->route('empleado');

        $reglas['dni'] = [
            'required',
            'digits:8',
            Rule::unique('empleados', 'dni')->ignore($id),
        ];

        $reglas['codigo_empleado'] = [
            'required',
            'digits_between:4,6',
            Rule::unique('empleados', 'codigo_empleado')->ignore($id),
        ];

        $reglas['user_id'] = [
            'nullable',
            Rule::unique('empleados', 'user_id')->ignore($id),
            Rule::exists('users', 'id')->where('rol', 'empleado'),
        ];

        return $reglas;
    }
}