@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-2xl shadow p-6 max-w-3xl">

    <h1 class="text-2xl font-bold mb-6">
        Editar Usuario
    </h1>

    <form action="{{ route('users.update',$user) }}"
          method="POST">

        @csrf
        @method('PUT')

        <!-- Inputs -->

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded-xl">
            Actualizar
        </button>

    </form>

</div>

@endsection