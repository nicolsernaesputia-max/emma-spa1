<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Cliente;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Panel administrador
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $citas = Cita::with(['cliente', 'servicio'])
            ->orderBy('fecha', 'desc')
            ->get();

        return view('citas.index', compact('citas'));
    }

    /*
    |--------------------------------------------------------------------------
    | Formulario reservar cita (cliente)
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $servicios = Servicio::orderBy('nombre')->get();

        return view('cliente.citas.create', compact('servicios'));
    }

    /*
    |--------------------------------------------------------------------------
    | Guardar cita
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'servicio_id' => 'required|exists:servicios,id',
            'fecha'       => 'required|date',
            'hora'        => 'required',
        ]);

        /*
        Buscar o crear cliente automáticamente
        */
        $cliente = Cliente::firstOrCreate(
            ['email' => Auth::user()->email],
            [
                'nombre'    => Auth::user()->name,
                'telefono'  => '',
                'direccion' => ''
            ]
        );

        /*
        Crear cita
        */
        Cita::create([
            'cliente_id'  => $cliente->id,
            'servicio_id' => $request->servicio_id,
            'fecha'       => $request->fecha,
            'hora'        => $request->hora,
            'estado'      => 'pendiente'
        ]);

        return redirect()
            ->route('cliente.citas')
            ->with('success', 'Cita reservada correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | Mis citas (cliente)
    |--------------------------------------------------------------------------
    */

    public function misCitas()
    {
        $cliente = Cliente::where(
            'email',
            Auth::user()->email
        )->first();

        $citas = [];

        if ($cliente) {

            $citas = Cita::with('servicio')
                ->where('cliente_id', $cliente->id)
                ->latest()
                ->get();
        }

        return view('cliente.citas.index', compact('citas'));
    }

    /*
    |--------------------------------------------------------------------------
    | Mostrar cita
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $cita = Cita::with(['cliente', 'servicio'])
            ->findOrFail($id);

        return view('citas.show', compact('cita'));
    }

    /*
    |--------------------------------------------------------------------------
    | Editar (administrador)
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $cita = Cita::findOrFail($id);

        $clientes = Cliente::orderBy('nombre')->get();

        $servicios = Servicio::orderBy('nombre')->get();

        return view('citas.edit', compact(
            'cita',
            'clientes',
            'servicios'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Actualizar (administrador)
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $cita = Cita::findOrFail($id);

        $request->validate([
            'cliente_id'  => 'required|exists:clientes,id',
            'servicio_id' => 'required|exists:servicios,id',
            'fecha'       => 'required|date',
            'hora'        => 'required',
            'estado'      => 'required'
        ]);

        $cita->update([
            'cliente_id'  => $request->cliente_id,
            'servicio_id' => $request->servicio_id,
            'fecha'       => $request->fecha,
            'hora'        => $request->hora,
            'estado'      => $request->estado
        ]);

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita actualizada correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | Eliminar (administrador)
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $cita = Cita::findOrFail($id);

        $cita->delete();

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita eliminada correctamente.');
    }
}