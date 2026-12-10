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

    public function show(Request $request, int $id){
        $producto  = Producto::findOrFail($id);
        return response()->json($producto, 200);
    }
}
