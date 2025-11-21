<?php

namespace App\Http\Controllers;

use App\Models\DetalleVenta;
use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Http\Request;

class DetalleVentaController extends Controller
{
    public function index()
    {
        $detalleVentas = DetalleVenta::with('venta', 'producto')->get();
        return view('detalle_ventas.index', compact('detalleVentas'));
    }

    public function create()
    {
        $ventas = Venta::all();
        $productos = Producto::all();
        return view('detalle_ventas.create', compact('ventas', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venta_id' => 'required|exists:ventas,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        DetalleVenta::create($request->all());
        return redirect()->route('detalle-ventas.index')->with('success', 'Detalle de venta agregado correctamente.');
    }

    public function show(DetalleVenta $detalleVenta)
    {
        return view('detalle_ventas.show', compact('detalleVenta'));
    }

    public function edit(DetalleVenta $detalleVenta)
    {
        $ventas = Venta::all();
        $productos = Producto::all();
        return view('detalle_ventas.edit', compact('detalleVenta', 'ventas', 'productos'));
    }

    public function update(Request $request, DetalleVenta $detalleVenta)
    {
        $request->validate([
            'venta_id' => 'required|exists:ventas,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $detalleVenta->update($request->all());
        return redirect()->route('detalle-ventas.index')->with('success', 'Detalle de venta actualizado correctamente.');
    }

    public function destroy(DetalleVenta $detalleVenta)
    {
        $detalleVenta->delete();
        return redirect()->route('detalle-ventas.index')->with('success', 'Detalle de venta eliminado correctamente.');
    }
}
