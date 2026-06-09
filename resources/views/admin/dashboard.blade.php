@extends('layouts.admin')

@section('content')

@php
use App\Models\User;
use App\Models\Producto;
use App\Models\Cita;
use App\Models\Servicio;

$usuarios           = User::count();
$productos          = Producto::count();
$servicios          = Servicio::count();
$citas              = Cita::count();
$ultimasCitas       = Cita::latest()->take(5)->get();
$productosBajoStock = Producto::where('stock', '<', 5)->get();
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --gold:    #C9A96E;
        --gold-lt: #E8D5B0;
        --cream:   #F9F5F0;
        --ink:     #1A1A1A;
        --muted:   #6B6B6B;
        --rule:    #E8E0D6;
        --danger:  #C0392B;
        --danger-lt: #FDECEA;
    }

    .ea-body    { font-family: 'Inter', sans-serif; color: var(--ink); background: var(--cream); }
    .ea-display { font-family: 'Cormorant Garamond', serif; }

    /* ── HEADER ── */
    .ea-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--ink);
        border-radius: 1.25rem;
        padding: 2rem 2.5rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .ea-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 90% 50%, rgba(201,169,110,.1) 0%, transparent 60%);
        pointer-events: none;
    }
    .ea-header-left {}
    .ea-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-size: .68rem;
        font-weight: 600;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: .75rem;
    }
    .ea-eyebrow::before {
        content: '';
        display: inline-block;
        width: 1.25rem;
        height: 1px;
        background: var(--gold);
    }
    .ea-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(1.8rem, 3vw, 2.6rem);
        font-weight: 300;
        color: #fff;
        margin: 0 0 .35rem;
        line-height: 1.1;
    }
    .ea-header h1 em { font-style: normal; color: var(--gold); }
    .ea-header p {
        font-size: .82rem;
        color: rgba(255,255,255,.45);
        max-width: 55ch;
        line-height: 1.7;
    }
    .ea-header-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: .75rem;
        flex-shrink: 0;
    }
    .ea-admin-badge {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-size: .68rem;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--gold);
        border: 1px solid rgba(201,169,110,.3);
        border-radius: 2rem;
        padding: .35rem .9rem;
    }
    .ea-admin-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--gold);
    }
    .ea-btn-logout {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .5rem 1rem;
        background: transparent;
        color: rgba(255,255,255,.35);
        border: 1px solid rgba(255,255,255,.1);
        border-radius: .5rem;
        font-size: .72rem;
        font-weight: 500;
        letter-spacing: .06em;
        text-transform: uppercase;
        cursor: pointer;
        transition: border-color .2s, color .2s, background .2s;
    }
    .ea-btn-logout:hover {
        border-color: rgba(192,57,43,.45);
        color: #e07070;
        background: rgba(192,57,43,.06);
    }
    @media (max-width: 768px) {
        .ea-header { flex-direction: column; align-items: flex-start; gap: 1.25rem; }
        .ea-header-right { align-items: flex-start; }
    }

    /* ── STATS ── */
    .ea-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: #fff;
        border: 1px solid var(--rule);
        border-radius: 1rem;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    @media (max-width: 900px) { .ea-stats { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .ea-stats { grid-template-columns: 1fr; } }

    .ea-stat {
        padding: 1.75rem 2rem;
        border-right: 1px solid var(--rule);
        transition: background .2s;
        display: flex;
        flex-direction: column;
        gap: .3rem;
    }
    .ea-stat:last-child { border-right: none; }
    .ea-stat:hover { background: var(--cream); }

    .ea-stat-label {
        font-size: .68rem;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--muted);
    }
    .ea-stat-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.5rem;
        font-weight: 400;
        color: var(--ink);
        line-height: 1;
    }
    .ea-stat-icon {
        margin-top: .5rem;
        width: 1.5rem;
        height: 1.5rem;
        color: var(--gold);
        opacity: .6;
    }

    /* ── SECCIÓN ── */
    .ea-section { margin-bottom: 2rem; }
    .ea-section-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 1.25rem;
        padding-bottom: .75rem;
        border-bottom: 1px solid var(--rule);
    }
    .ea-section-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        font-weight: 400;
        color: var(--ink);
    }
    .ea-section-link {
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--gold);
        text-decoration: none;
    }
    .ea-section-link:hover { text-decoration: underline; }

    /* ── ACCIONES RÁPIDAS ── */
    .ea-actions {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    @media (max-width: 1024px) { .ea-actions { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px)  { .ea-actions { grid-template-columns: 1fr; } }

    .ea-action {
        display: block;
        background: #fff;
        border: 1px solid var(--rule);
        border-radius: 1rem;
        padding: 1.5rem;
        text-decoration: none;
        color: inherit;
        transition: border-color .2s, box-shadow .2s, transform .15s;
        position: relative;
        overflow: hidden;
    }
    .ea-action::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 2px;
        background: var(--gold);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .25s;
    }
    .ea-action:hover { border-color: var(--gold-lt); box-shadow: 0 4px 20px rgba(201,169,110,.1); transform: translateY(-2px); }
    .ea-action:hover::after { transform: scaleX(1); }

    .ea-action-icon {
        width: 2rem;
        height: 2rem;
        color: var(--gold);
        margin-bottom: 1rem;
    }
    .ea-action-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: .25rem;
    }
    .ea-action-desc {
        font-size: .75rem;
        color: var(--muted);
    }

    /* ── PANEL (tabla / lista) ── */
    .ea-panel {
        background: #fff;
        border: 1px solid var(--rule);
        border-radius: 1rem;
        overflow: hidden;
    }
    .ea-panel-body { padding: 0 1.75rem 1.75rem; }

    /* tabla */
    .ea-table { width: 100%; border-collapse: collapse; }
    .ea-table thead tr {
        border-bottom: 1px solid var(--rule);
    }
    .ea-table th {
        text-align: left;
        padding: 1.1rem 0;
        font-size: .68rem;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--muted);
    }
    .ea-table tbody tr {
        border-bottom: 1px solid var(--rule);
        transition: background .15s;
    }
    .ea-table tbody tr:last-child { border-bottom: none; }
    .ea-table tbody tr:hover { background: var(--cream); }
    .ea-table td {
        padding: 1rem 0;
        font-size: .85rem;
        color: var(--ink);
        vertical-align: middle;
    }
    .ea-table td:first-child { color: var(--muted); font-size: .8rem; }

    .ea-badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .3rem .75rem;
        border-radius: 2rem;
        font-size: .7rem;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        background: rgba(201,169,110,.12);
        color: #9a7540;
        border: 1px solid rgba(201,169,110,.25);
    }

    /* stock bajo */
    .ea-stock-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid var(--rule);
    }
    .ea-stock-row:last-child { border-bottom: none; }
    .ea-stock-name { font-size: .875rem; font-weight: 500; color: var(--ink); }
    .ea-stock-qty {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        font-size: .75rem;
        font-weight: 600;
        color: var(--danger);
        background: var(--danger-lt);
        border-radius: 2rem;
        padding: .25rem .75rem;
    }

    /* empty */
    .ea-empty {
        text-align: center;
        padding: 3rem;
        color: var(--muted);
        font-size: .85rem;
    }
    .ea-empty-icon { color: var(--gold); opacity: .4; margin: 0 auto 1rem; display: block; }

    /* two col layout */
    .ea-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    @media (max-width: 900px) { .ea-grid-2 { grid-template-columns: 1fr; } }
</style>

<div class="ea-body">

    {{-- ── HEADER ── --}}
    <div class="ea-header">
        <div class="ea-header-left">
            <div class="ea-eyebrow">Emma Spa — Administración</div>
            <h1>Panel <em>administrativo</em></h1>
            <p>Gestiona clientes, servicios, citas, productos y ventas desde un solo lugar.</p>
        </div>

        <div class="ea-header-right">
            <div class="ea-admin-badge">{{ Auth::user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="ea-btn-logout">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>

    {{-- ── STATS ── --}}
    <div class="ea-stats">
        <div class="ea-stat">
            <div class="ea-stat-label">Usuarios</div>
            <div class="ea-stat-value">{{ $usuarios }}</div>
            <svg class="ea-stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>
            </svg>
        </div>
        <div class="ea-stat">
            <div class="ea-stat-label">Productos</div>
            <div class="ea-stat-value">{{ $productos }}</div>
            <svg class="ea-stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 01-8 0"/>
            </svg>
        </div>
        <div class="ea-stat">
            <div class="ea-stat-label">Citas</div>
            <div class="ea-stat-value">{{ $citas }}</div>
            <svg class="ea-stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <div class="ea-stat">
            <div class="ea-stat-label">Servicios</div>
            <div class="ea-stat-value">{{ $servicios }}</div>
            <svg class="ea-stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
            </svg>
        </div>
    </div>

    {{-- ── ACCIONES RÁPIDAS ── --}}
    <div class="ea-section">
        <div class="ea-section-head">
            <h2 class="ea-section-title">Acciones rápidas</h2>
        </div>

        <div class="ea-actions">
            <a href="{{ route('productos.create') }}" class="ea-action">
                <svg class="ea-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/>
                </svg>
                <div class="ea-action-title">Nuevo producto</div>
                <div class="ea-action-desc">Registrar en boutique</div>
            </a>

            <a href="{{ route('servicios.create') }}" class="ea-action">
                <svg class="ea-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
                <div class="ea-action-title">Nuevo servicio</div>
                <div class="ea-action-desc">Agregar tratamiento</div>
            </a>

            <a href="{{ route('citas.create') }}" class="ea-action">
                <svg class="ea-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                    <line x1="12" y1="14" x2="12" y2="18"/><line x1="10" y1="16" x2="14" y2="16"/>
                </svg>
                <div class="ea-action-title">Nueva cita</div>
                <div class="ea-action-desc">Agendar reserva</div>
            </a>

            <a href="{{ route('users.index') }}" class="ea-action">
                <svg class="ea-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>
                </svg>
                <div class="ea-action-title">Usuarios</div>
                <div class="ea-action-desc">Gestionar clientes</div>
            </a>
        </div>
    </div>

    {{-- ── ÚLTIMAS CITAS + STOCK BAJO ── --}}
    <div class="ea-grid-2">

        {{-- Últimas citas --}}
        <div>
            <div class="ea-section-head">
                <h2 class="ea-section-title">Últimas citas</h2>
                <a href="{{ route('citas.index') }}" class="ea-section-link">Ver todas →</a>
            </div>
            <div class="ea-panel">
                <div class="ea-panel-body">
                    @if($ultimasCitas->count())
                        <table class="ea-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ultimasCitas as $cita)
                                    <tr>
                                        <td>#{{ $cita->id }}</td>
                                        <td>{{ $cita->fecha }}</td>
                                        <td>{{ $cita->hora }}</td>
                                        <td><span class="ea-badge">{{ ucfirst($cita->estado) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="ea-empty">
                            <svg class="ea-empty-icon" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            No hay citas registradas aún.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stock bajo --}}
        <div>
            <div class="ea-section-head">
                <h2 class="ea-section-title">Stock bajo</h2>
                <a href="{{ route('productos.index') }}" class="ea-section-link">Ver productos →</a>
            </div>
            <div class="ea-panel">
                <div class="ea-panel-body">
                    @if($productosBajoStock->count())
                        @foreach($productosBajoStock as $producto)
                            <div class="ea-stock-row">
                                <div class="ea-stock-name">{{ $producto->nombre }}</div>
                                <div class="ea-stock-qty">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                                    </svg>
                                    {{ $producto->stock }} uds.
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="ea-empty">
                            <svg class="ea-empty-icon" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            Todos los productos tienen stock suficiente.
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>

@endsection