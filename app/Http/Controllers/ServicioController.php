<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::with('categoria')->get();

        return view('servicios.index', compact('servicios'));
    }

    public function create()
    {
        $categorias = Categoria::all();

        return view('servicios.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:255',
            'descripcion'  => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
            'duracion'     => 'nullable|integer|min:1',
            'precio'       => 'required|numeric|min:0',
        ]);

        Servicio::create($request->only('nombre', 'descripcion', 'categoria_id', 'duracion', 'precio'));

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio creado correctamente.');
    }

    public function show(string $id)
    {
        $servicio = Servicio::with('categoria')->findOrFail($id);

        return view('servicios.show', compact('servicio'));
    }

    public function edit(string $id)
    {
        $servicio   = Servicio::findOrFail($id);
        $categorias = Categoria::all();

        return view('servicios.edit', compact('servicio', 'categorias'));
    }

    public function update(Request $request, string $id)
    {
        $servicio = Servicio::findOrFail($id);

        $request->validate([
            'nombre'       => 'required|string|max:255',
            'descripcion'  => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
            'duracion'     => 'nullable|integer|min:1',
            'precio'       => 'required|numeric|min:0',
        ]);

        $servicio->update($request->only('nombre', 'descripcion', 'categoria_id', 'duracion', 'precio'));

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->delete();

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio eliminado correctamente.');
    }
}