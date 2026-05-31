<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Muestra la lista de todos los productos (Para el Panel de gestión interna)
    public function index()
    {
        $productos = Producto::with('categoria')->get();
        return view('productos.index', compact('productos'));
    }

    // Muestra el detalle de un producto específico
    public function show($id)
    {
        $producto = Producto::with('categoria')->findOrFail($id);
        return view('productos.show', compact('producto'));
    }

    // ── [RETO 1]: Galería con filtros de categoría ──
    public function galeria(Request $request)
    {
        // Traemos todas las categorías para llenar el <select>
        $categorias = Categoria::all();

        // Consulta base con Eager Loading para evitar problema N+1
        $query = Producto::with('categoria');

        // Filtramos por la columna exacta de tu BD 'id_categoria' si viene el parámetro en la URL
        if ($request->filled('categoria')) {
            $query->where('id_categoria', $request->categoria);
        }

        $productos = $query->get();

        // Enviamos ambas variables de forma estricta a la vista
        return view('productos.galeria', compact('productos', 'categorias'));
    }
}