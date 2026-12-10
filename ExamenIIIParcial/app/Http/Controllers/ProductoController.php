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

    function store(Request $request) {

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'codigo' => ['required', 'string', 'max:20', 'unique:productos,codigo'],
            'precio' => ['required', 'decimal:2', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);
        $producto = new Producto();
        $producto->nombre = $datos['nombre'];
        $producto->codigo = $datos['codigo'];
        $producto->precio = $datos['precio'];
        $producto->stock = $datos['stock'];

       
        $producto->save();

        return response()->json($producto, 201);
    }

    function update(Request $request, $id) {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $datos = $request->validate([
            'nombre' => ['sometimes', 'string', 'max:100'],
            'codigo' => ['sometimes', 'string', 'max:20', 'unique:productos,codigo,' . $id],
            'precio' => ['sometimes', 'decimal:2', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]);

        $producto->update($datos);

        return response()->json($producto, 200);
    }

    function destroy($id) {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $producto->delete();

        return response()->json(['message' => 'Producto eliminado'], 200);
    }
}
