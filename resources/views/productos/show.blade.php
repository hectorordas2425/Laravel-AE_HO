@extends('layouts.app')

@section('content')
    <div style="max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
        <h1 style="text-align:center; color:#333; margin-bottom: 20px;">🛍️ Detalle del Producto</h1>

        <div style="font-size: 18px; line-height: 1.6;">
            <p><strong>ID:</strong> {{ $producto->id }}</p>
            <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
            <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
            <p><strong>Precio:</strong> <span style="color:green; font-weight:bold;">{{
