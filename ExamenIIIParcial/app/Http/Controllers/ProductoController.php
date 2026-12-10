<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    function index() {

        $productos = Producto::all();

        return response()->json($productos,201);

    }

    function search($id) {

        $producto = Producto::find($id);

        if ($producto) {
            return response()->json($producto, 201);
        } else {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
    }
}
