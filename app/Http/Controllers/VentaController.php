<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('cliente', 'detalleVentas.producto')->get();
        return view('ventas.index', compact('ventas'));
    }


    public function create()
    {
        $clientes = Cliente::all();
        $productos = Producto::all();
        return view('ventas.create', compact('clientes', 'productos'));
    }


    
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'metodo_pago' => 'required|string|max:50',
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $total = 0;
                $productosInsuficientes = [];

                // Primera pasada: verificar stock
                foreach ($request->productos as $p) {
                    $producto = Producto::find($p['id']);

                    if ($producto->stock < $p['cantidad']) {
                        $productosInsuficientes[] = [
                            'producto' => $producto->nombre,
                            'stock_actual' => $producto->stock,
                            'cantidad_solicitada' => $p['cantidad']
                        ];
                    }

                    $subtotal = $producto->precio * $p['cantidad'];
                    $total += $subtotal;
                }

                // Si hay productos con stock insuficiente, lanzar error
                if (!empty($productosInsuficientes)) {
                    $mensajeError = "Stock insuficiente:<br>";
                    foreach ($productosInsuficientes as $item) {
                        $mensajeError .= "- {$item['producto']}: Stock actual {$item['stock_actual']}, solicitado {$item['cantidad_solicitada']}<br>";
                    }
                    throw new \Exception($mensajeError);
                }

                // Crear la venta
                $venta = Venta::create([
                    'cliente_id' => $request->cliente_id,
                    'total' => $total,
                    'metodo_pago' => $request->metodo_pago,
                    'fecha' => now(),
                ]);

                // Segunda pasada: crear detalles y actualizar stock
                foreach ($request->productos as $p) {
                    $producto = Producto::find($p['id']);
                    $subtotal = $producto->precio * $p['cantidad'];

                    DetalleVenta::create([
                        'venta_id' => $venta->id,
                        'producto_id' => $producto->id,
                        'cantidad' => $p['cantidad'],
                        'precio_unitario' => $producto->precio,
                        'subtotal' => $subtotal
                    ]);

                    // Descontar stock
                    $producto->stock -= $p['cantidad'];
                    $producto->save();
                }
            });

            return redirect()->route('ventas.index')
                ->with('success', 'Venta registrada correctamente.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Venta $venta)
    {
        $venta->load('cliente', 'detalleVentas.producto');
        return view('ventas.show', compact('venta'));
    }

    public function edit(Venta $venta)
    {
        $clientes = Cliente::all();
        $productos = Producto::all();
        $venta->load('detalleVentas');
        return view('ventas.edit', compact('venta', 'clientes', 'productos'));
    }

    public function update(Request $request, Venta $venta)
    {
        // Aquí se puede implementar la actualización de venta y detalle de productos
        return redirect()->route('ventas.index')->with('info', 'Actualización de venta aún no implementada.');
    }

    public function destroy(Venta $venta)
    {
        $venta->delete();
        return redirect()->route('ventas.index')->with('success', 'Venta eliminada correctamente.');
    }
}
