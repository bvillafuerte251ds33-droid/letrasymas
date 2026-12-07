<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\User;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Mostrar el listado de clientes con búsqueda y paginación.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $clientes = Cliente::query()
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where(function ($q) use ($buscar) {
                    $q->where('dni', 'like', "$buscar%")
                      ->orWhere('apellidos', 'like', "%$buscar%")
                      ->orWhere('nombres', 'like', "%$buscar%");
                });
            })
            ->withCount('pedidos')
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    /**
     * Mostrar el formulario para registrar un nuevo cliente.
     */
    public function create()
    {
        return view('clientes.create', [
            'cliente' => new Cliente(),
            'cuentas' => $this->cuentasDisponibles(),
        ]);
    }

    /**
     * Guardar un nuevo cliente.
     */
    public function store(StoreClienteRequest $request)
    {
        Cliente::create($request->validated());

        return redirect()->route('clientes.index')
            ->with('ok', 'Cliente registrado correctamente.');
    }

    /**
     * Mostrar la ficha del cliente y sus últimos pedidos.
     */
    public function show(Cliente $cliente)
    {
        $pedidos = $cliente->pedidos()
            ->orderByDesc('fecha_pedido')
            ->take(5)
            ->get();

        $cliente->load('user');

        return view('clientes.show', compact('cliente', 'pedidos'));
    }

    /**
     * Mostrar el formulario para editar un cliente.
     */
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', [
            'cliente' => $cliente,
            'cuentas' => $this->cuentasDisponibles($cliente),
        ]);
    }

    /**
     * Actualizar los datos de un cliente.
     */
    public function update(
        UpdateClienteRequest $request,
        Cliente $cliente
    ) {
        $cliente->update($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('ok', 'Datos del cliente actualizados.');
    }

    /**
     * Eliminar un cliente solamente si no tiene pedidos.
     */
    public function destroy(Cliente $cliente)
    {
        if ($cliente->pedidos()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar: el cliente tiene pedidos registrados.'
            );
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('ok', 'Cliente eliminado correctamente.');
    }

    /**
     * Obtener las cuentas de usuario disponibles para vincular.
     */
    private function cuentasDisponibles(?Cliente $cliente = null)
    {
        return User::where('rol', 'cliente')
            ->where(function ($q) use ($cliente) {
                $q->whereDoesntHave('cliente');

                if ($cliente?->user_id) {
                    $q->orWhere('id', $cliente->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }
}