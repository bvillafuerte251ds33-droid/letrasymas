<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SesionController extends Controller
{
    /**
     * Mostrar el formulario de inicio de sesión.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Validar e iniciar sesión.
     */
    public function store(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        $recordar = $request->boolean('recordar');

        // Comprobar las credenciales.
        if (!Auth::attempt($credenciales, $recordar)) {
            throw ValidationException::withMessages([
                'email' => 'El correo o la contraseña son incorrectos.',
            ]);
        }

        // Renovar la sesión por seguridad.
        $request->session()->regenerate();

        $usuario = Auth::user();

        // Comprobar que el empleado tenga una ficha activa.
        if ($usuario->rol === 'empleado') {

            $empleado = $usuario->empleado;

            if (!$empleado || !$empleado->activo) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Tu cuenta de empleado está desactivada. Comunícate con el administrador.',
                    ]);
            }
        }

        // Acceso correcto.
        return redirect()->intended(route('inicio'))
            ->with('exito', '¡Bienvenido a LETRAS & MÁS!');
    }

    /**
     * Cerrar sesión.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')
            ->with('exito', 'Has cerrado sesión correctamente.');
    }
}