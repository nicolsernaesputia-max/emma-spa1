@extends('layouts.cliente')

@section('content')

<style>

.reserva-header{
    margin-bottom:50px;
}

.reserva-subtitle{
    color:#c9a84c;
    font-size:11px;
    letter-spacing:4px;
    text-transform:uppercase;
    margin-bottom:15px;
}

.reserva-title{
    font-family:'Cormorant Garamond',serif;
    font-size:60px;
    font-weight:300;
    color:#111;
    line-height:1;
}

.reserva-description{
    margin-top:15px;
    color:#888;
    line-height:1.8;
}

.reserva-card{
    background:white;
    border-radius:35px;
    padding:50px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    position:relative;
    overflow:hidden;
}

.reserva-card::before{
    content:'';
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:4px;
    background:#c9a84c;
}

.form-group{
    margin-bottom:30px;
}

.form-label{
    display:block;
    color:#111;
    font-size:13px;
    letter-spacing:2px;
    text-transform:uppercase;
    margin-bottom:12px;
}

.form-control{
    width:100%;
    padding:18px 22px;
    border:1px solid rgba(201,168,76,.25);
    border-radius:18px;
    background:#faf8f4;
    outline:none;
    transition:.3s;
    font-size:15px;
}

.form-control:focus{
    border-color:#c9a84c;
    box-shadow:0 0 20px rgba(201,168,76,.15);
}

.btn-reservar{
    width:100%;
    border:none;
    background:#c9a84c;
    color:white;
    padding:20px;
    border-radius:20px;
    font-size:12px;
    letter-spacing:3px;
    text-transform:uppercase;
    cursor:pointer;
    position:relative;
    overflow:hidden;
    transition:.4s;
}

.btn-reservar::before{
    content:'';
    position:absolute;
    inset:0;
    background:#111;
    transform:translateX(-100%);
    transition:.4s;
}

.btn-reservar span{
    position:relative;
    z-index:2;
}

.btn-reservar:hover::before{
    transform:translateX(0);
}

.reserva-footer{
    margin-top:30px;
    text-align:center;
    color:#999;
    line-height:1.8;
    font-size:14px;
}

</style>


<div class="reserva-header">

    <div class="reserva-subtitle">
        Emma Spa Collection
    </div>

    <h1 class="reserva-title">
        Reservar Cita
    </h1>

    <div class="reserva-description">
        Selecciona tu tratamiento favorito y agenda tu próxima experiencia de bienestar y belleza.
    </div>

</div>


<div class="reserva-card">

<form action="{{ route('citas.store') }}" method="POST">

    @csrf

    <div class="form-group">

        <label class="form-label">
            Servicio
        </label>

        <select name="servicio_id" class="form-control">

            @foreach($servicios as $servicio)

                <option value="{{ $servicio->id }}">
                    {{ $servicio->nombre }}
                    -
                    ${{ number_format($servicio->precio,0,',','.') }}
                </option>

            @endforeach

        </select>

    </div>


    <div class="form-group">

        <label class="form-label">
            Fecha
        </label>

        <input
            type="date"
            name="fecha"
            class="form-control"
            required>

    </div>


    <div class="form-group">

        <label class="form-label">
            Hora
        </label>

        <input
            type="time"
            name="hora"
            class="form-control"
            required>

    </div>


    <button type="submit" class="btn-reservar">

        <span>
            Reservar Cita
        </span>

    </button>


    <div class="reserva-footer">

        ✨ Tu momento de relajación comienza aquí.<br>

        Emma Spa • Belleza • Bienestar • Exclusividad

    </div>

</form>

</div>

@endsection