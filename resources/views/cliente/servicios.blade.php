@extends('layouts.cliente')

@section('content')

<style>

.services-header{
    margin-bottom:60px;
}

.services-subtitle{
    color:#c9a84c;
    font-size:11px;
    letter-spacing:4px;
    text-transform:uppercase;
    margin-bottom:15px;
}

.services-title{
    font-family:'Cormorant Garamond',serif;
    font-size:60px;
    font-weight:300;
    color:#111;
    line-height:1;
}

.services-description{
    color:#8b8b8b;
    margin-top:15px;
    font-size:15px;
}

.services-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
    gap:35px;
}

.service-card{
    background:white;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 10px 35px rgba(0,0,0,.07);
    transition:.4s;
    position:relative;
}

.service-card:hover{
    transform:translateY(-12px);
    box-shadow:0 25px 50px rgba(0,0,0,.12);
}

.service-image{
    height:240px;
    background:linear-gradient(135deg,#faf8f4,#f4eee0);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:90px;
    position:relative;
}

.service-image::after{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(to top,rgba(0,0,0,.05),transparent);
}

.service-body{
    padding:35px;
}

.service-name{
    font-family:'Cormorant Garamond',serif;
    font-size:38px;
    color:#111;
    margin-bottom:18px;
}

.service-description{
    color:#777;
    line-height:1.9;
    font-size:14px;
}

.service-info{
    margin-top:30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.service-price{
    color:#c9a84c;
    font-size:34px;
    font-weight:600;
}

.service-duration{
    color:#999;
    font-size:13px;
}

.reserve-button{
    margin-top:35px;
    display:block;
    text-align:center;
    background:#c9a84c;
    color:white;
    text-decoration:none;
    padding:18px;
    border-radius:18px;
    letter-spacing:2px;
    text-transform:uppercase;
    font-size:12px;
    position:relative;
    overflow:hidden;
    transition:.4s;
}

.reserve-button::before{
    content:'';
    position:absolute;
    inset:0;
    background:#111;
    transform:translateX(-100%);
    transition:.4s;
}

.reserve-button span{
    position:relative;
    z-index:2;
}

.reserve-button:hover::before{
    transform:translateX(0);
}

.empty-card{
    background:white;
    border-radius:30px;
    padding:70px;
    text-align:center;
    box-shadow:0 10px 35px rgba(0,0,0,.07);
}

</style>


<div class="services-header">

    <div class="services-subtitle">
        Emma Spa Collection
    </div>

    <h1 class="services-title">
        Servicios Emma Spa
    </h1>

    <div class="services-description">
        Descubre nuestros tratamientos exclusivos y reserva una experiencia de bienestar y belleza.
    </div>

</div>


<div class="services-grid">

@forelse($servicios as $servicio)

<div class="service-card">

    <div class="service-image">
        ✨
    </div>

    <div class="service-body">

        <div class="service-name">
            {{ $servicio->nombre }}
        </div>

        <div class="service-description">
            {{ $servicio->descripcion }}
        </div>

        <div class="service-info">

            <div>

                <div class="service-price">
                    ${{ number_format($servicio->precio,0,',','.') }}
                </div>

                <div class="service-duration">
                    ⏱ {{ $servicio->duracion }} minutos
                </div>

            </div>

        </div>

        <a href="{{ route('cliente.reservar') }}"
           class="reserve-button">

            <span>
                Reservar cita
            </span>

        </a>

    </div>

</div>

@empty

<div class="empty-card">

    <h2 style="
    font-family:'Cormorant Garamond',serif;
    font-size:45px;
    font-weight:300;
    color:#111;">
        No hay servicios disponibles
    </h2>

    <p style="
    margin-top:20px;
    color:#888;">
        Próximamente añadiremos nuevos tratamientos para ti.
    </p>

</div>

@endforelse

</div>

@endsection