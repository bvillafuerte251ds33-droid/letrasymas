
<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogoController;
// Página principal
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');

    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});
// Catálogo público de productos
Route::get('/catalogo', [CatalogoController::class, 'index'])
    ->name('catalogo.index');
// Cerrar sesión
Route::post('/logout', [SesionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Módulos administrativos: administrador y empleado
Route::middleware(['auth', 'rol:administrador,empleado'])->group(function () {

    // Clientes
    Route::resource('clientes', ClienteController::class);

});

// Solo administrador
Route::middleware(['auth', 'rol:administrador'])->group(function () {

    // Empleados
    Route::resource('empleados', EmpleadoController::class)
        ->parameters(['empleados' => 'empleado'])
        ->except(['destroy']);

    Route::patch('empleados/{empleado}/estado', [
        EmpleadoController::class,
        'cambiarEstado'
    ])->name('empleados.estado');

    // Usuarios y administración de roles
    Route::resource('usuarios', UsuarioController::class)
        ->parameters(['usuarios' => 'user'])
        ->except(['show']);

});
