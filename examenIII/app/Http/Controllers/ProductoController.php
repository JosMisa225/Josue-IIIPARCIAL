<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index() {
        $productos = Producto::orderBy('id') ->get();
        return response()->json($productos, 200);

    }

    public function show(int $id){
        $producto  = Producto::findOrFail($id);
        return response()->json($producto, 200);
    }

    public function store(Request $request){
        $datos=$request->validate([
            'codigo'=>['required', 'regex:/^[0-9]{20}$/', 'unique:productos,codigo'], 
            'nombre' => ['required', 'string', 'max:100'], 
            'precio' => [],
            'stock' => ['required', 'integer'],
        ]);

        $producto = new Producto();
        $producto->codigo = $datos['codigo'];
        $producto->nombre = $datos['nombre'];
        $producto->precio = $datos['precio'];
        $producto->stock = $datos['stock'];
        $producto-> save();

        return response()->json($producto, 201);
        
    }

    public function update(Request $request, int $id){
        $producto = Producto::findOrFail($id);
        $datos=$request->validate([
            'codigo'=>['required', 'regex:/^[0-9]{20}$/', Rule::unique('productos', 'codigo')->ignore($producto)], 
            'nombre' => ['required', 'string', 'max:100'], 
            'precio' => [],
            'stock' => ['required', 'integer'],
        ]);

        $producto->codigo = $datos['codigo'];
        $producto->nombre = $datos['nombre'];
        $producto->precio = $datos['precio'];
        $producto->stock = $datos['stock'];
        $producto-> save();

        return response()->json($producto, 200);
        
    }

    public function destroy(int $id){
        $producto = Producto::findOrFail($id);
        $producto->delete();
        return response()->noContent();
    }
}
