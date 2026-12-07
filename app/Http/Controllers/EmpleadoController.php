<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use App\Models\Empleado;
use App\Models\User;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    /**
     * Mostrar empleados con búsqueda, filtros y paginación.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $cargoSeleccionado = $request->input('cargo', '');
        $estadoSeleccionado = $request->input('estado', 'activos');

        $consulta = Empleado::query()->with('user');

        // Búsqueda por nombres, apellidos, DNI o código.
        if ($buscar !== '') {
            $consulta->where(function ($q) use ($buscar) {
                $q->where('nombres', 'like', "%{$buscar}%")
                    ->orWhere('apellidos', 'like', "%{$buscar}%")
                    ->orWhere('dni', 'like', "%{$buscar}%")
                    ->orWhere('codigo_empleado', 'like', "%{$buscar}%");
            });
        }

        // Filtro por cargo.
        if ($cargoSeleccionado !== '') {
            $consulta->deCargo($cargoSeleccionado);
        }

        // Filtro por estado.
        if ($estadoSeleccionado === 'activos') {
            $consulta->where('activo', true);
        } elseif ($estadoSeleccionado === 'inactivos') {
            $consulta->where('activo', false);
        }

        $empleados = $consulta
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('empleados.index', [
            'empleados' => $empleados,
            'buscar' => $buscar,
            'cargoSeleccionado' => $cargoSeleccionado,
            'estadoSeleccionado' => $estadoSeleccionado,
            'cargos' => Empleado::CARGOS,
        ]);
    }

    /**
     * Mostrar formulario para registrar un empleado.
     */
    public function create()
    {
        $cuentas = User::where('rol', 'empleado')
            ->whereDoesntHave('empleado')
            ->orderBy('name')
            ->get();

        return view('empleados.create', [
            'cargos' => Empleado::CARGOS,
            'cuentas' => $cuentas,
        ]);
    }

    /**
     * Guardar un nuevo empleado.
     */
    public function store(StoreEmpleadoRequest $request)
    {
        Empleado::create($request->validated());

        return redirect()
            ->route('empleados.index')
            ->with('exito', 'Empleado registrado correctamente.');
    }

    /**
     * Mostrar la ficha de un empleado.
     */
    public function show(Empleado $empleado)
    {
        $empleado->load('user');

        return view('empleados.show', compact('empleado'));
    }

    /**
     * Mostrar formulario para editar un empleado.
     */
    public function edit(Empleado $empleado)
    {
        $cuentas = User::where('rol', 'empleado')
            ->where(function ($consulta) use ($empleado) {
                $consulta->whereDoesntHave('empleado')
                    ->orWhere('id', $empleado->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('empleados.edit', [
            'empleado' => $empleado,
            'cargos' => Empleado::CARGOS,
            'cuentas' => $cuentas,
        ]);
    }

    /**
     * Actualizar los datos de un empleado.
     */
    public function update(
        UpdateEmpleadoRequest $request,
        Empleado $empleado
    ) {
        $empleado->update($request->validated());

        return redirect()
            ->route('empleados.show', $empleado)
            ->with('exito', 'Datos del empleado actualizados correctamente.');
    }

    /**
     * Activar o desactivar un empleado.
     */
    public function cambiarEstado(Empleado $empleado)
    {
        $empleado->update([
            'activo' => !$empleado->activo,
        ]);

        $mensaje = $empleado->activo
            ? 'Empleado activado correctamente.'
            : 'Empleado desactivado correctamente.';

        return redirect()
            ->route('empleados.index')
            ->with('exito', $mensaje);
    }
}