<?php

namespace App\Http\Controllers;
use App\Models\Producto;

class CatalogoController extends Controller
{
    public function index()
    {
        $productos = Producto::where('activo', true)
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        return view('catalogo.index', compact('productos'));
    }
}