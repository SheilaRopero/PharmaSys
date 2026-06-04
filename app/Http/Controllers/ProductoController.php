<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Listar todos los productos
    public function index()
    {
        $productos = Producto::with('categoria')->paginate(10);
        return view('inventario.productos.index', compact('productos'));
    }

    // Mostrar formulario para crear producto
    public function create()
    {
        $categorias = Categoria::where('estado', 'activo')->get();
        return view('inventario.productos.create', compact('categorias'));
    }

    // Guardar producto
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'codigo_barras' => 'required|string|unique:productos',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'presentacion' => 'nullable|string',
            'marca' => 'nullable|string',
            'lote' => 'nullable|string',
            'fecha_vencimiento' => 'nullable|date',
            'estado' => 'required|in:activo,inactivo',
        ]);

        Producto::create($validated);

        return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente');
    }

    // Mostrar formulario para editar
    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('estado', 'activo')->get();
        return view('inventario.productos.edit', compact('producto', 'categorias'));
    }

    // Actualizar producto
    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'codigo_barras' => 'required|string|unique:productos,codigo_barras,' . $producto->id_producto . ',id_producto',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'presentacion' => 'nullable|string',
            'marca' => 'nullable|string',
            'lote' => 'nullable|string',
            'fecha_vencimiento' => 'nullable|date',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $producto->update($validated);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado exitosamente');
    }

    // Eliminar producto
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente');
    }
}