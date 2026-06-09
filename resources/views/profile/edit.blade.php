@extends('layouts.cliente')

@section('content')

<style>

.ep-profile{
    max-width:900px;
    margin:auto;
}

.ep-header{
    margin-bottom:50px;
}

.ep-eyebrow{
    color:var(--gold);
    letter-spacing:4px;
    text-transform:uppercase;
    font-size:11px;
    display:block;
    margin-bottom:15px;
}

.ep-title{
    font-family:var(--serif);
    font-size:55px;
    font-weight:300;
    color:var(--dark);
}

.ep-sub{
    color:#888;
    margin-top:15px;
}

.ep-card{
    background:white;
    padding:50px;
    border-radius:30px;
    box-shadow:0 15px 40px rgba(0,0,0,.06);
}

.ep-group{
    margin-bottom:25px;
}

.ep-label{
    display:block;
    margin-bottom:10px;
    color:#666;
    font-size:13px;
    letter-spacing:2px;
    text-transform:uppercase;
}

.ep-input{
    width:100%;
    padding:18px;
    border:none;
    background:#faf8f4;
    border-radius:18px;
    font-size:15px;
    outline:none;
    transition:.3s;
}

.ep-input:focus{
    box-shadow:0 0 0 2px rgba(201,168,76,.3);
}

.ep-btn{
    border:none;
    background:var(--gold);
    color:white;
    padding:18px 40px;
    border-radius:18px;
    cursor:pointer;
    font-size:13px;
    letter-spacing:2px;
    text-transform:uppercase;
    transition:.4s;
}

.ep-btn:hover{
    background:#111;
}

</style>


<div class="ep-profile">

    <div class="ep-header">

        <span class="ep-eyebrow">
            Mi cuenta
        </span>

        <h1 class="ep-title">
            Perfil Emma Spa
        </h1>

        <p class="ep-sub">
            Administra tu información personal.
        </p>

    </div>


    <div class="ep-card">

        <form method="POST" action="{{ route('profile.update') }}">

            @csrf
            @method('PATCH')

            <div class="ep-group">

                <label class="ep-label">
                    Nombre
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name',Auth::user()->name) }}"
                    class="ep-input">

            </div>


            <div class="ep-group">

                <label class="ep-label">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email',Auth::user()->email) }}"
                    class="ep-input">

            </div>


            <button class="ep-btn">

                Guardar cambios

            </button>

        </form>

    </div>

</div>

@endsection