@extends('layouts.app')

@section('content')
    <h1 style="text-align:center; margin-top:20px;"> Listado de Productos</h1>

    @if ($productos->isEmpty())
        <p style="text-align:center;">No hay productos registrados.</p>
    @else
        <table border="1" cellspacing="0" cellpadding="10" style="margin: 20px auto; border-collapse: collapse; width: 90%; text-align: center;">
            <thead style="background-color: #f0f0f0;">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio (€)</th>
                    <th>Stock</th>
                    <th>Detalles</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->descripcion }}</td>
                        <td>{{ number_format($producto->precio, 2) }}</td>
                        <td>{{ $producto->stock }}</td>
                        <td><a href="{{ route('productos.show', $producto->id) }}" style="color: blue; text-decoration: none;">Ver más</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
