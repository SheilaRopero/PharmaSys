<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('usuario')->orderBy('created_at', 'desc')->paginate(10);
        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::where('estado', 'activo')->get();
        return view('ventas.create', compact('productos'));
    }

    public function store(Request $request)
{
    \Log::info('Iniciando registro de venta', $request->all());

    $validated = $request->validate([
        'cliente_nombre' => 'required|string|max:255',
        'cliente_email' => 'nullable|email',
        'cliente_telefono' => 'nullable|string|max:20',
        'cliente_documento' => 'nullable|string|max:20',
        'productos' => 'required|json',
        'descuento_general' => 'nullable|numeric|min:0',
        'impuesto' => 'nullable|numeric|min:0',
        'notas' => 'nullable|string',
    ]);

    try {
        DB::beginTransaction();

        // Decodificar productos JSON
        $productos = json_decode($request->productos, true);
        
        if (empty($productos)) {
            throw new \Exception('Debes agregar al menos un producto');
        }

        // Generar número de factura
        $numero_factura = 'FAC-' . date('Ymd') . '-' . str_pad(Venta::count() + 1, 5, '0', STR_PAD_LEFT);

        $subtotal = 0;
        $descuento_total = floatval($validated['descuento_general'] ?? 0);
        $impuesto = floatval($validated['impuesto'] ?? 0);

        // Crear venta
        $venta = Venta::create([
            'numero_factura' => $numero_factura,
            'id_usuario' => auth()->id(),
            'cliente_nombre' => $validated['cliente_nombre'],
            'cliente_email' => $validated['cliente_email'] ?? null,
            'cliente_telefono' => $validated['cliente_telefono'] ?? null,
            'cliente_documento' => $validated['cliente_documento'] ?? null,
            'descuento' => $descuento_total,
            'impuesto' => $impuesto,
            'estado' => 'completada',
            'notas' => $validated['notas'] ?? null,
            'subtotal' => 0,
            'total' => 0,
        ]);

        \Log::info('Venta creada', ['id' => $venta->id_venta]);

        // Crear detalles de venta
        foreach ($productos as $prod) {
            $producto = Producto::findOrFail($prod['id']);
            
            $cantidad = intval($prod['cantidad']);
            $precio_unitario = floatval($producto->precio_venta);
            $descuento_linea = floatval($prod['descuento'] ?? 0);
            $subtotal_linea = ($cantidad * $precio_unitario) - $descuento_linea;

            DetalleVenta::create([
                'id_venta' => $venta->id_venta,
                'id_producto' => $prod['id'],
                'cantidad' => $cantidad,
                'precio_unitario' => $precio_unitario,
                'descuento_linea' => $descuento_linea,
                'subtotal_linea' => $subtotal_linea,
            ]);

            // Actualizar stock
            $producto->decrement('stock', $cantidad);

            $subtotal += $subtotal_linea;

            \Log::info('Detalle creado', [
                'producto_id' => $prod['id'],
                'cantidad' => $cantidad,
                'subtotal_linea' => $subtotal_linea
            ]);
        }

        // Calcular total
        $total = $subtotal - $descuento_total + $impuesto;

        // Actualizar totales en la venta
        $venta->update([
            'subtotal' => $subtotal,
            'total' => $total,
        ]);

        DB::commit();

        \Log::info('Venta registrada exitosamente', ['id' => $venta->id_venta, 'total' => $total]);

        return redirect()->route('ventas.show', $venta->id_venta)->with('success', 'Venta registrada exitosamente');
        
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error al registrar venta', ['error' => $e->getMessage()]);
        
        return back()
            ->with('error', 'Error al registrar la venta: ' . $e->getMessage())
            ->withInput();
    }
}

    public function show(Venta $venta)
    {
        $venta->load('usuario', 'detalles.producto');
        return view('ventas.show', compact('venta'));
    }

    public function destroy(Venta $venta)
    {
        if ($venta->estado == 'cancelada') {
            return back()->with('error', 'Esta venta ya ha sido cancelada');
        }

        foreach ($venta->detalles as $detalle) {
            $detalle->producto->update([
                'stock' => $detalle->producto->stock + $detalle->cantidad
            ]);
        }

        $venta->update(['estado' => 'cancelada']);

        return redirect()->route('ventas.index')->with('success', 'Venta cancelada exitosamente');
    }
}