<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Producto_HO_Controller;

// Ruta principal: redirige a la lista de productos
Route::get('/', function () {
    return redirect('/productos');
});

// Rutas para los productos
Route::get('/productos', [Producto_HO_Controller::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [Producto_HO_Controller::class, 'show'])->name('productos.show');
