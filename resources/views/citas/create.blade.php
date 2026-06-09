@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <h1 class="text-2xl font-bold mb-4">
        Nueva Cita
    </h1>

    <form>

        <input type="text"
               placeholder="Detalle de la cita"
               class="w-full border rounded-lg p-3 mb-4">

        <button type="submit"
                class="bg-pink-600 text-white px-4 py-2 rounded-lg">
            Guardar
        </button>

    </form>

</div>

@endsection