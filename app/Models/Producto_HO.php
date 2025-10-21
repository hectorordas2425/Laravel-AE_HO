<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto_HO extends Model
{
    use HasFactory;

    protected $table = 'productos_HO';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock'
    ];
}
