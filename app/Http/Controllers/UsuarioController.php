<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    /**
     * Listar y buscar usuarios.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $rol = $request->input('rol', '');

        $usuarios = User::query()
            ->when($buscar, function ($consulta) use ($buscar) {
                $consulta->where(function ($q) use ($buscar) {
                    $q->where('name', 'like', "%{$buscar}%")
                      ->orWhere('email', 'like', "%{$buscar}%");
                });
            })
            ->when($rol, function ($consulta) use ($rol) {
                $consulta->where('rol', $rol);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('usuarios.index', compact('usuarios', 'buscar', 'rol'));
    }

    /**
     * Mostrar formulario de registro.
     */
    public function create()
    {
        return view('usuarios.create');
    }

    /**
     * Registrar un usuario.
     */
    public function store(StoreUserRequest $request)
    {
        User::create($request->validated());

        return redirect()
            ->route('usuarios.index')
            ->with('exito', 'Usuario registrado correctamente.');
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(User $user)
    {
        return view('usuarios.edit', compact('user'));
    }

    /**
     * Actualizar un usuario.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $datos = $request->validated();

        // El administrador no puede cambiar su propio rol.
        if ($user->is(Auth::user()) && $datos['rol'] !== $user->rol) {
            return back()
                ->withInput()
                ->with('error', 'No puedes cambiar tu propio rol.');
        }

        // Si la contraseña está vacía, se conserva la anterior.
        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $user->update($datos);

        return redirect()
            ->route('usuarios.index')
            ->with('exito', 'Usuario actualizado correctamente.');
    }

    /**
     * Eliminar un usuario.
     */
    public function destroy(User $user)
    {
        // Impedir que el administrador elimine su propia cuenta.
        if ($user->is(Auth::user())) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        // Proteger usuarios vinculados a clientes o empleados.
        if ($user->cliente()->exists() || $user->empleado()->exists()) {
            return back()->with(
                'error',
                'No puedes eliminar este usuario porque está vinculado a un cliente o empleado.'
            );
        }

        $user->delete();

        return redirect()
            ->route('usuarios.index')
            ->with('exito', 'Usuario eliminado correctamente.');
    }
}
