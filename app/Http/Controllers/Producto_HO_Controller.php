<?php

namespace App\Http\Controllers;

use App\Models\Producto_HO;
use Illuminate\Http\Request;

class Producto_HO_Controller extends Controller
{
    // Método para mostrar todos los productos
    public function index()
    {
        $productos = Producto_HO::all();
        return view('productos.index', compact('productos'));
    }

    // Método para mostrar un producto concreto por ID
    public function show($id)
    {
        $producto = Producto_HO::findOrFail($id);
        return view('productos.show', compact('producto'));
    }
}
