<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['categoria', 'proveedor'])->get();

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias  = Categoria::all();
        $proveedores = Proveedor::all();

        return view('productos.create', compact('categorias', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria_id'  => 'required|exists:categorias,id',
            'proveedor_id'  => 'required|exists:proveedores,id',   // ✅ fix: proveedores
            'nombre'        => 'required|string|max:255',
            'descripcion'   => 'nullable|string',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta'  => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
        ]);

        Producto::create($request->only(
            'categoria_id', 'proveedor_id', 'nombre',
            'descripcion', 'precio_compra', 'precio_venta', 'stock'
        ));

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function show(string $id)
    {
        $producto = Producto::with(['categoria', 'proveedor'])->findOrFail($id);

        return view('productos.show', compact('producto'));
    }

    public function edit(string $id)
    {
        $producto    = Producto::findOrFail($id);
        $categorias  = Categoria::all();
        $proveedores = Proveedor::all();

        return view('productos.edit', compact('producto', 'categorias', 'proveedores'));
    }

    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'categoria_id'  => 'required|exists:categorias,id',
            'proveedor_id'  => 'required|exists:proveedores,id',   // ✅ fix: proveedores
            'nombre'        => 'required|string|max:255',
            'descripcion'   => 'nullable|string',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta'  => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
        ]);

        $producto->update($request->only(
            'categoria_id', 'proveedor_id', 'nombre',
            'descripcion', 'precio_compra', 'precio_venta', 'stock'
        ));

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}