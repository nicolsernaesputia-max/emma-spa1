@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">
            Gestión de Citas
        </h1>

        <a href="{{ route('citas.create') }}"
           class="bg-pink-600 text-white px-4 py-2 rounded-lg">
            Nueva Cita
        </a>

    </div>

    <p class="text-gray-500">
        Aquí aparecerán las citas registradas.
    </p>

</div>

@endsection