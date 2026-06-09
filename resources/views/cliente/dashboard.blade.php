@extends('layouts.cliente')
 
@section('content')
 
<style>
    /* ── HERO ── */
    .ep-hero {
        position: relative;
        background: var(--dark);
        overflow: hidden;
        padding: 5rem 5rem 4.5rem;
        margin-bottom: 3rem;
    }
    .ep-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 80% at 80% 50%, rgba(201,168,76,.08) 0%, transparent 70%),
            linear-gradient(rgba(201,168,76,.025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(201,168,76,.025) 1px, transparent 1px);
        background-size: auto, 60px 60px, 60px 60px;
        pointer-events: none;
    }
    .ep-hero-inner {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 4rem;
        align-items: center;
        position: relative;
        z-index: 1;
        max-width: 1200px;
    }
    .ep-eyebrow {
        font-family: var(--sans);
        font-size: 11px;
        font-weight: 400;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold);
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }
    .ep-eyebrow::before {
        content: '';
        display: inline-block;
        width: 28px;
        height: 1px;
        background: var(--gold);
    }
    .ep-hero h1 {
        font-family: var(--serif);
        font-size: clamp(2.8rem, 5vw, 4.5rem);
        font-weight: 300;
        line-height: 1.05;
        color: white;
        margin-bottom: 1.25rem;
    }
    .ep-hero h1 em { font-style: italic; color: var(--gold-lt); }
    .ep-hero p {
        font-size: 15px;
        font-weight: 300;
        line-height: 1.85;
        color: rgba(255,255,255,.45);
        max-width: 42ch;
        margin-bottom: 2.5rem;
    }
    .ep-hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }
 
    .ep-btn-gold {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 30px;
        background: var(--gold);
        color: var(--dark);
        font-family: var(--sans);
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-decoration: none;
        border: none;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: color .4s;
    }
    .ep-btn-gold::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--dark2);
        transform: translateX(-101%);
        transition: transform .4s cubic-bezier(.76,0,.24,1);
    }
    .ep-btn-gold:hover { color: white; }
    .ep-btn-gold:hover::before { transform: translateX(0); }
    .ep-btn-gold span { position: relative; z-index: 1; }
    .ep-btn-gold svg { position: relative; z-index: 1; width: 13px; height: 13px; }
 
    .ep-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 28px;
        background: transparent;
        border: 1px solid rgba(255,255,255,.18);
        color: rgba(255,255,255,.65);
        font-family: var(--sans);
        font-size: 11px;
        font-weight: 400;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-decoration: none;
        transition: border-color .3s, color .3s;
    }
    .ep-btn-outline:hover { border-color: var(--gold); color: var(--gold); }
 
    /* Art deco ring */
    .ep-hero-art {
        width: 240px;
        height: 240px;
        border-radius: 50%;
        border: 1px solid rgba(201,168,76,.2);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex-shrink: 0;
    }
    .ep-hero-art::before {
        content: '';
        position: absolute;
        inset: 18px;
        border-radius: 50%;
        border: 1px dashed rgba(201,168,76,.12);
    }
    .ep-hero-initials {
        font-family: var(--serif);
        font-size: 5rem;
        font-weight: 300;
        color: rgba(201,168,76,.45);
        letter-spacing: -.02em;
        line-height: 1;
    }
    @media (max-width: 900px) {
        .ep-hero { padding: 3.5rem 2rem 3rem; }
        .ep-hero-inner { grid-template-columns: 1fr; }
        .ep-hero-art { display: none; }
    }
 
    /* ── STATS BAR ── */
    .ep-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: white;
        border-top: 2px solid var(--gold);
        margin-bottom: 4rem;
    }
    @media (max-width: 768px) { .ep-stats { grid-template-columns: repeat(2, 1fr); } }
    .ep-stat {
        padding: 1.75rem 2rem;
        border-right: 1px solid rgba(201,168,76,.12);
        transition: background .2s;
    }
    .ep-stat:last-child { border-right: none; }
    .ep-stat:hover { background: var(--cream); }
    .ep-stat-label {
        font-size: 10px;
        font-weight: 400;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: .6rem;
    }
    .ep-stat-value {
        font-family: var(--serif);
        font-size: 2.5rem;
        font-weight: 300;
        color: var(--dark);
        line-height: 1;
    }
    .ep-stat-sub { font-size: 12px; color: var(--muted); margin-top: .3rem; }
 
    /* ── SECTION ── */
    .ep-section { margin-bottom: 4rem; }
    .ep-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 2rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid rgba(201,168,76,.15);
    }
    .ep-section-label {
        font-size: 10px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold);
        display: block;
        margin-bottom: 6px;
    }
    .ep-section-title {
        font-family: var(--serif);
        font-size: 1.9rem;
        font-weight: 300;
        color: var(--dark);
        line-height: 1;
    }
    .ep-section-link {
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--gold);
        text-decoration: none;
        position: relative;
    }
    .ep-section-link::after {
        content: '';
        position: absolute;
        bottom: -2px; left: 0;
        width: 0; height: 1px;
        background: var(--gold);
        transition: width .3s;
    }
    .ep-section-link:hover::after { width: 100%; }
 
    /* ── QUICK CARDS ── */
    .ep-quick-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1px;
        background: rgba(201,168,76,.1);
    }
    @media (max-width: 1024px) { .ep-quick-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px)  { .ep-quick-grid { grid-template-columns: 1fr; } }
 
    .ep-quick-card {
        display: block;
        background: white;
        padding: 2rem 1.75rem;
        text-decoration: none;
        color: inherit;
        transition: background .25s;
        position: relative;
        overflow: hidden;
    }
    .ep-quick-card::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 2px;
        background: var(--gold);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .35s cubic-bezier(.76,0,.24,1);
    }
    .ep-quick-card:hover { background: var(--cream); }
    .ep-quick-card:hover::after { transform: scaleX(1); }
    .ep-quick-icon { width: 1.75rem; height: 1.75rem; color: var(--gold); margin-bottom: 1.1rem; opacity: .8; }
    .ep-quick-title {
        font-family: var(--serif);
        font-size: 1.2rem;
        font-weight: 400;
        color: var(--dark);
        margin-bottom: .4rem;
    }
    .ep-quick-desc { font-size: 13px; font-weight: 300; color: var(--muted); line-height: 1.65; }
 
    /* ── PRODUCT CARDS ── */
    .ep-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: rgba(201,168,76,.1); }
    @media (max-width: 1024px) { .ep-grid-3 { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px)  { .ep-grid-3 { grid-template-columns: 1fr; } }
 
    .ep-product-card {
        background: white;
        overflow: hidden;
        transition: background .2s;
    }
    .ep-product-card:hover { background: var(--cream); }
    .ep-product-img {
        height: 10rem;
        background: var(--cream);
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid rgba(201,168,76,.1);
        transition: background .2s;
    }
    .ep-product-card:hover .ep-product-img { background: rgba(201,168,76,.06); }
    .ep-product-body { padding: 1.5rem; }
    .ep-product-name { font-size: 14px; font-weight: 500; color: var(--dark); margin-bottom: .5rem; }
    .ep-product-price { font-family: var(--serif); font-size: 1.5rem; font-weight: 300; color: var(--gold); }
 
    /* ── SERVICE CARDS ── */
    .ep-service-card {
        background: white;
        border-left: 2px solid var(--gold);
        padding: 1.75rem 2rem;
        transition: background .2s, padding-left .25s;
    }
    .ep-service-card:hover { background: var(--cream); padding-left: 2.4rem; }
    .ep-service-name { font-family: var(--serif); font-size: 1.3rem; font-weight: 400; color: var(--dark); margin-bottom: .5rem; }
    .ep-service-desc { font-size: 13px; font-weight: 300; color: var(--muted); line-height: 1.75; margin-bottom: 1rem; }
    .ep-service-price { font-size: 11px; font-weight: 500; letter-spacing: 2px; text-transform: uppercase; color: var(--gold); }
 
    /* ── EMPTY ── */
    .ep-empty {
        grid-column: 1 / -1;
        background: white;
        border: 1px dashed rgba(201,168,76,.25);
        padding: 3.5rem;
        text-align: center;
        color: var(--muted);
        font-size: 14px;
        font-weight: 300;
    }
</style>
 
{{-- ── HERO ── --}}
<div class="ep-hero reveal">
    <div class="ep-hero-inner">
        <div>
            <div class="ep-eyebrow">Emma Spa &amp; Wellness</div>
            <h1>Bienvenida,<br><em>{{ Auth::user()->name }}</em></h1>
            <p>Gestiona tus citas, descubre tratamientos exclusivos y encuentra los productos que mejor cuidan de ti.</p>
            <div class="ep-hero-actions">
                <a href="{{ route('cliente.reservar') }}" class="ep-btn-gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span>Reservar cita</span>
                </a>
                <a href="{{ route('cliente.servicios') }}" class="ep-btn-outline">Ver servicios</a>
            </div>
        </div>
        <div class="ep-hero-art">
            <span class="ep-hero-initials">ES</span>
        </div>
    </div>
</div>
 
{{-- ── STATS ── --}}
<div class="ep-stats reveal">
    <div class="ep-stat">
        <div class="ep-stat-label">Servicios</div>
        <div class="ep-stat-value">{{ \App\Models\Servicio::count() }}</div>
        <div class="ep-stat-sub">Disponibles</div>
    </div>
    <div class="ep-stat">
        <div class="ep-stat-label">Productos</div>
        <div class="ep-stat-value">{{ \App\Models\Producto::count() }}</div>
        <div class="ep-stat-sub">En boutique</div>
    </div>
    <div class="ep-stat">
        <div class="ep-stat-label">Citas</div>
        <div class="ep-stat-value">{{ \App\Models\Cita::count() }}</div>
        <div class="ep-stat-sub">Registradas</div>
    </div>
    <div class="ep-stat">
        <div class="ep-stat-label">Nivel</div>
        <div class="ep-stat-value" style="font-size:1.6rem; color:var(--gold);">Premium</div>
        <div class="ep-stat-sub">Experiencia Emma</div>
    </div>
</div>
 
{{-- ── ACCESOS RÁPIDOS ── --}}
<div class="ep-section reveal">
    <div class="ep-section-head">
        <div>
            <span class="ep-section-label">Navegación</span>
            <h2 class="ep-section-title">Accesos rápidos</h2>
        </div>
    </div>
    <div class="ep-quick-grid">
        <a href="{{ route('cliente.servicios') }}" class="ep-quick-card">
            <svg class="ep-quick-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
            <div class="ep-quick-title">Servicios</div>
            <div class="ep-quick-desc">Explora todos nuestros tratamientos de belleza y bienestar.</div>
        </a>
        <a href="{{ route('cliente.citas') }}" class="ep-quick-card">
            <svg class="ep-quick-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <div class="ep-quick-title">Mis citas</div>
            <div class="ep-quick-desc">Consulta y administra tus reservas activas.</div>
        </a>
        <a href="{{ route('cliente.productos') }}" class="ep-quick-card">
            <svg class="ep-quick-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            <div class="ep-quick-title">Boutique Emma</div>
            <div class="ep-quick-desc">Adquiere productos profesionales para el cuidado personal.</div>
        </a>
        <a href="{{ route('profile.edit') }}" class="ep-quick-card">
            <svg class="ep-quick-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <div class="ep-quick-title">Mi perfil</div>
            <div class="ep-quick-desc">Actualiza tu información personal y preferencias.</div>
        </a>
    </div>
</div>
 
{{-- ── PRODUCTOS DESTACADOS ── --}}
<div class="ep-section reveal">
    <div class="ep-section-head">
        <div>
            <span class="ep-section-label">Boutique</span>
            <h2 class="ep-section-title">Productos destacados</h2>
        </div>
        <a href="{{ route('cliente.productos') }}" class="ep-section-link">Ver todos →</a>
    </div>
    <div class="ep-grid-3">
        @forelse(\App\Models\Producto::latest()->take(3)->get() as $producto)
            <div class="ep-product-card">
                <div class="ep-product-img">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1" opacity=".4">
                        <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                    </svg>
                </div>
                <div class="ep-product-body">
                    <div class="ep-product-name">{{ $producto->nombre }}</div>
                    <div class="ep-product-price">${{ number_format($producto->precio_venta, 0, ',', '.') }}</div>
                </div>
            </div>
        @empty
            <div class="ep-empty">No hay productos registrados aún.</div>
        @endforelse
    </div>
</div>
 
{{-- ── SERVICIOS POPULARES ── --}}
<div class="ep-section reveal">
    <div class="ep-section-head">
        <div>
            <span class="ep-section-label">Tratamientos</span>
            <h2 class="ep-section-title">Servicios populares</h2>
        </div>
        <a href="{{ route('cliente.servicios') }}" class="ep-section-link">Ver todos →</a>
    </div>
    <div class="ep-grid-3">
        @forelse(\App\Models\Servicio::latest()->take(3)->get() as $servicio)
            <div class="ep-service-card">
                <div class="ep-service-name">{{ $servicio->nombre }}</div>
                <div class="ep-service-desc">{{ \Illuminate\Support\Str::limit($servicio->descripcion, 100) }}</div>
                <div class="ep-service-price">${{ number_format($servicio->precio, 0, ',', '.') }}</div>
            </div>
        @empty
            <div class="ep-empty">No hay servicios registrados aún.</div>
        @endforelse
    </div>
</div>
 
@endsection