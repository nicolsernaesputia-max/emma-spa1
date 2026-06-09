@extends('layouts.cliente')

@section('content')

<style>

.citas-header{
    margin-bottom:70px;
}

.citas-subtitle{
    color:#c9a84c;
    letter-spacing:5px;
    text-transform:uppercase;
    font-size:11px;
    margin-bottom:15px;
}

.citas-title{
    font-family:'Cormorant Garamond',serif;
    font-size:70px;
    font-weight:300;
    color:#111;
    line-height:1;
}

.citas-description{
    color:#777;
    margin-top:20px;
    line-height:1.8;
}

.citas-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(360px,1fr));
    gap:35px;
}

.cita-card{
    background:white;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 15px 45px rgba(0,0,0,.08);
    transition:.5s;
    border:1px solid rgba(201,168,76,.15);
    position:relative;
}

.cita-card::after{
    content:'';
    position:absolute;
    left:0;
    bottom:0;
    width:100%;
    height:3px;
    background:#c9a84c;
    transform:scaleX(0);
    transition:.4s;
}

.cita-card:hover{
    transform:translateY(-12px);
    box-shadow:0 30px 70px rgba(0,0,0,.15);
}

.cita-card:hover::after{
    transform:scaleX(1);
}

.cita-top{
    height:170px;
    background:linear-gradient(135deg,#111,#1d1d1d);
    display:flex;
    justify-content:center;
    align-items:center;
}

.cita-top svg{
    width:70px;
    height:70px;
    color:#c9a84c;
}

.cita-body{
    padding:35px;
}

.cita-servicio{
    font-family:'Cormorant Garamond',serif;
    font-size:40px;
    color:#111;
    margin-bottom:25px;
}

.info{
    display:flex;
    align-items:center;
    gap:10px;
    color:#777;
    margin-bottom:15px;
}

.info svg{
    width:18px;
    color:#c9a84c;
}

.estado{
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
    border-radius:50px;
    font-size:11px;
    letter-spacing:2px;
    text-transform:uppercase;
    font-weight:600;
}

.estado-pendiente{
    background:#fff8e3;
    color:#c9a84c;
}

.estado-confirmada{
    background:#e8fff0;
    color:#27ae60;
}

.estado-completada{
    background:#edf5ff;
    color:#2980b9;
}

.estado-cancelada{
    background:#ffecec;
    color:#e74c3c;
}

.btn-detalles{
    display:block;
    text-align:center;
    margin-top:30px;
    padding:18px;
    border-radius:18px;
    background:#c9a84c;
    color:white;
    text-decoration:none;
    text-transform:uppercase;
    letter-spacing:2px;
    font-size:12px;
    overflow:hidden;
    position:relative;
}

.btn-detalles::before{
    content:'';
    position:absolute;
    inset:0;
    background:#111;
    transform:translateX(-100%);
    transition:.4s;
}

.btn-detalles:hover::before{
    transform:translateX(0);
}

.btn-detalles span{
    position:relative;
    z-index:2;
}

.empty-card{
    background:white;
    border-radius:30px;
    padding:90px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.empty-title{
    font-family:'Cormorant Garamond',serif;
    font-size:55px;
    font-weight:300;
    color:#111;
}

.empty-text{
    color:#777;
    margin-top:20px;
    line-height:1.8;
}

</style>


<div class="citas-header">

    <div class="citas-subtitle">
        Historial
    </div>

    <div class="citas-title">
        Mis Citas
    </div>

    <div class="citas-description">
        Consulta todas tus reservas y sigue tu experiencia en Emma Spa.
    </div>

</div>


<div class="citas-grid">

@forelse($citas as $cita)

<div class="cita-card">

    <div class="cita-top">

        <svg fill="none" stroke="currentColor" stroke-width="1.5"
             viewBox="0 0 24 24">

            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>

        </svg>

    </div>

    <div class="cita-body">

        <div class="cita-servicio">
            {{ $cita->servicio->nombre ?? 'Sin servicio' }}
        </div>

        <div class="info">

            <svg fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path d="M8 7V3m8 4V3m-9 8h10"/>
                <rect x="3" y="5" width="18" height="16" rx="2"/>
            </svg>

            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}

        </div>

        <div class="info">

            <svg fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>

            {{ $cita->hora }}

        </div>


        @if($cita->estado=='pendiente')
            <span class="estado estado-pendiente">
                Pendiente
            </span>
        @elseif($cita->estado=='confirmada')
            <span class="estado estado-confirmada">
                Confirmada
            </span>
        @elseif($cita->estado=='completada')
            <span class="estado estado-completada">
                Completada
            </span>
        @else
            <span class="estado estado-cancelada">
                Cancelada
            </span>
        @endif


        <a href="{{ route('citas.show',$cita->id) }}"
           class="btn-detalles">

            <span>
                Ver detalles
            </span>

        </a>

    </div>

</div>

@empty

<div class="empty-card">

    <div class="empty-title">
        No tienes citas registradas
    </div>

    <div class="empty-text">
        Agenda tu primera experiencia de bienestar y belleza en Emma Spa.
    </div>

</div>

@endforelse

</div>

@endsection