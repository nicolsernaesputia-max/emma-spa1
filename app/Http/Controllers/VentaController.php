<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('cliente')->orderBy('created_at', 'desc')->get();

        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $clientes  = Cliente::orderBy('nombre')->get();
        $productos = Producto::orderBy('nombre')->get();

        return view('ventas.create', compact('clientes', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha'      => 'required|date',
            'total'      => 'required|numeric|min:0',
            'estado'     => 'nullable|in:completada,pendiente,cancelada',
            'notas'      => 'nullable|string',
        ]);

        Venta::create($request->only('cliente_id', 'fecha', 'total', 'estado', 'notas'));

        return redirect()
            ->route('ventas.index')
            ->with('success', 'Venta registrada correctamente.');
    }

    public function show(string $id)
    {
        $venta = Venta::with('cliente')->findOrFail($id);

        return view('ventas.show', compact('venta'));
    }

    public function edit(string $id)
    {
        $venta     = Venta::findOrFail($id);
        $clientes  = Cliente::orderBy('nombre')->get();
        $productos = Producto::orderBy('nombre')->get();

        return view('ventas.edit', compact('venta', 'clientes', 'productos'));
    }

    public function update(Request $request, string $id)
    {
        $venta = Venta::findOrFail($id);

        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha'      => 'required|date',
            'total'      => 'required|numeric|min:0',
            'estado'     => 'nullable|in:completada,pendiente,cancelada',
            'notas'      => 'nullable|string',
        ]);

        $venta->update($request->only('cliente_id', 'fecha', 'total', 'estado', 'notas'));

        return redirect()
            ->route('ventas.index')
            ->with('success', 'Venta actualizada correctamente.');
    }

    public function destroy(string $id)
    {
        $venta = Venta::findOrFail($id);
        $venta->delete();

        return redirect()
            ->route('ventas.index')
            ->with('success', 'Venta eliminada correctamente.');
    }
}