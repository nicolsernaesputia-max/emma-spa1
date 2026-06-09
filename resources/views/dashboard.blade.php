@extends('layouts.admin')

@section('content')

<div class="space-y-8">

```
<!-- Encabezado -->
<div class="flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Dashboard Administrativo
        </h1>

        <p class="text-gray-500 mt-1">
            Bienvenido nuevamente, {{ Auth::user()->name }}
        </p>
    </div>

    <div class="bg-white px-4 py-2 rounded-xl shadow">
        <span class="text-sm text-gray-500">
            Fecha:
        </span>

        <span class="font-semibold">
            {{ now()->format('d/m/Y') }}
        </span>
    </div>
</div>

<!-- Tarjetas -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition duration-300">
        <h3 class="text-gray-500 text-sm uppercase">
            Usuarios
        </h3>

        <p class="text-4xl font-bold text-indigo-600 mt-2">
            {{ \App\Models\User::count() }}
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition duration-300">
        <h3 class="text-gray-500 text-sm uppercase">
            Productos
        </h3>

        <p class="text-4xl font-bold text-green-600 mt-2">
            {{ \App\Models\Producto::count() }}
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition duration-300">
        <h3 class="text-gray-500 text-sm uppercase">
            Citas
        </h3>

        <p class="text-4xl font-bold text-yellow-500 mt-2">
            {{ \App\Models\Cita::count() }}
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition duration-300">
        <h3 class="text-gray-500 text-sm uppercase">
            Ventas
        </h3>

        <p class="text-4xl font-bold text-red-500 mt-2">
            ${{ number_format(\App\Models\Venta::sum('total'),0,',','.') }}
        </p>
    </div>

</div>

<!-- Accesos rápidos -->
<div class="bg-white rounded-2xl shadow p-6">

    <h2 class="text-xl font-bold mb-6">
        Accesos Rápidos
    </h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <a href="{{ route('users.index') }}"
           class="bg-indigo-600 text-white p-4 rounded-xl text-center hover:scale-105 transition">
            Usuarios
        </a>

        <a href="{{ route('productos.index') }}"
           class="bg-green-600 text-white p-4 rounded-xl text-center hover:scale-105 transition">
            Productos
        </a>

        <a href="{{ route('citas.index') }}"
           class="bg-yellow-500 text-white p-4 rounded-xl text-center hover:scale-105 transition">
            Citas
        </a>

        <a href="{{ route('ventas.index') }}"
           class="bg-red-500 text-white p-4 rounded-xl text-center hover:scale-105 transition">
            Ventas
        </a>

    </div>

</div>

<!-- Últimas citas -->
<div class="bg-white rounded-2xl shadow p-6">

    <h2 class="text-xl font-bold mb-4">
        Últimas Citas
    </h2>

    <table class="w-full">

        <thead>
            <tr class="border-b">
                <th class="text-left py-3">Cliente</th>
                <th class="text-left py-3">Fecha</th>
                <th class="text-left py-3">Estado</th>
            </tr>
        </thead>

        <tbody>

            @foreach(\App\Models\Cita::latest()->take(5)->get() as $cita)

                <tr class="border-b hover:bg-gray-50">

                    <td class="py-3">
                        {{ $cita->cliente->nombre ?? 'Sin cliente' }}
                    </td>

                    <td class="py-3">
                        {{ $cita->fecha }}
                    </td>

                    <td class="py-3">
                        {{ ucfirst($cita->estado) }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>
```

</div>

@endsection
