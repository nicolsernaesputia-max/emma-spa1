<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emma Spa — {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --gold:      #c9a84c;
            --gold-lt:   #e8cc80;
            --gold-dk:   #9a7a2e;
            --gold-bg:   rgba(201,168,76,.06);
            --cream:     #faf8f4;
            --dark:      #0e0d0b;
            --dark2:     #1a1815;
            --text:      #3a3530;
            --muted:     #8a8178;
            --border:    rgba(201,168,76,.14);
            --serif:     'Cormorant Garamond', Georgia, serif;
            --sans:      'Jost', sans-serif;
            --nav-h:     72px;
            --sidebar-w: 260px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--sans);
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ── CURSOR ── */
        .cursor {
            width: 8px; height: 8px;
            background: var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            transition: width .3s, height .3s;
        }
        .cursor-ring {
            width: 36px; height: 36px;
            border: 1px solid rgba(201,168,76,.35);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%, -50%);
            transition: width .3s, height .3s, border-color .3s;
        }

        /* ── TOP NAV ── */
        .ec-topnav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 200;
            height: var(--nav-h);
            background: rgba(250,248,244,.97);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 32px;
            gap: 24px;
        }

        /* Hamburger */
        .ec-hamburger {
            width: 36px; height: 36px;
            border: 1px solid var(--border);
            background: transparent;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            flex-shrink: 0;
            transition: border-color .3s;
        }
        .ec-hamburger:hover { border-color: var(--gold); }
        .ec-hamburger span {
            display: block;
            width: 16px; height: 1px;
            background: var(--text);
            transition: transform .35s, opacity .3s, width .3s;
        }
        .sidebar-open .ec-hamburger span:nth-child(1) { transform: translateY(6px) rotate(45deg); }
        .sidebar-open .ec-hamburger span:nth-child(2) { opacity: 0; width: 0; }
        .sidebar-open .ec-hamburger span:nth-child(3) { transform: translateY(-6px) rotate(-45deg); }

        /* Logo */
        .ec-topnav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .ec-topnav-logo img {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid rgba(201,168,76,.3);
        }
        .ec-topnav-name {
            font-family: var(--serif);
            font-size: 20px;
            font-weight: 300;
            color: var(--dark);
            letter-spacing: 2px;
        }
        .ec-topnav-name span { color: var(--gold); }

        /* Spacer */
        .ec-topnav-spacer { flex: 1; }

        /* Global search bar */
        .ec-search {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            border: 1px solid var(--border);
            padding: 0 16px;
            height: 38px;
            width: 260px;
            transition: border-color .3s, box-shadow .3s;
        }
        .ec-search:focus-within {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,.08);
        }
        .ec-search svg { width: 14px; height: 14px; color: var(--muted); flex-shrink: 0; }
        .ec-search input {
            border: none;
            background: transparent;
            font-family: var(--sans);
            font-size: 12px;
            font-weight: 300;
            color: var(--text);
            width: 100%;
            outline: none;
        }
        .ec-search input::placeholder { color: var(--muted); }

        /* Nav right cluster */
        .ec-topnav-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Notification bell */
        .ec-notif-btn {
            width: 38px; height: 38px;
            border: 1px solid var(--border);
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: border-color .3s;
            flex-shrink: 0;
        }
        .ec-notif-btn:hover { border-color: var(--gold); }
        .ec-notif-btn svg { width: 15px; height: 15px; color: var(--text); }
        .ec-notif-dot {
            position: absolute;
            top: 8px; right: 8px;
            width: 6px; height: 6px;
            background: var(--gold);
            border-radius: 50%;
            border: 1px solid var(--cream);
        }

        /* User pill */
        .ec-user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 16px 0 8px;
            height: 38px;
            border: 1px solid var(--border);
            background: transparent;
            cursor: default;
        }
        .ec-user-avatar {
            width: 24px; height: 24px;
            border-radius: 50%;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--serif);
            font-size: 11px;
            font-weight: 400;
            color: var(--dark);
            flex-shrink: 0;
            letter-spacing: .5px;
        }
        .ec-user-info { display: flex; flex-direction: column; }
        .ec-user-name-top {
            font-size: 12px;
            font-weight: 400;
            color: var(--dark);
            letter-spacing: .5px;
            line-height: 1.2;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .ec-user-role {
            font-size: 10px;
            color: var(--muted);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Logout button */
        .ec-logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 16px;
            background: transparent;
            border: 1px solid var(--border);
            color: var(--muted);
            font-family: var(--sans);
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: color .3s, border-color .3s;
            flex-shrink: 0;
        }
        .ec-logout-btn svg { width: 12px; height: 12px; }
        .ec-logout-btn:hover { color: #c0392b; border-color: rgba(192,57,43,.3); }

        /* ── SIDEBAR ── */
        .ec-sidebar {
            position: fixed;
            top: var(--nav-h);
            left: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: white;
            border-right: 1px solid var(--border);
            z-index: 100;
            display: flex;
            flex-direction: column;
            transform: translateX(-100%);
            transition: transform .4s cubic-bezier(.76,0,.24,1);
            overflow-y: auto;
        }
        .sidebar-open .ec-sidebar { transform: translateX(0); }

        /* Sidebar overlay */
        .ec-sidebar-overlay {
            position: fixed;
            inset: var(--nav-h) 0 0 0;
            background: rgba(14,13,11,.25);
            z-index: 99;
            opacity: 0;
            pointer-events: none;
            transition: opacity .4s;
        }
        .sidebar-open .ec-sidebar-overlay { opacity: 1; pointer-events: all; }

        /* Sidebar nav section */
        .ec-sidebar-section {
            padding: 28px 24px 0;
        }
        .ec-sidebar-label {
            font-size: 9px;
            font-weight: 400;
            letter-spacing: 3.5px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ec-sidebar-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .ec-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            text-decoration: none;
            color: var(--muted);
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 1px;
            text-transform: uppercase;
            position: relative;
            transition: color .25s, background .25s;
            margin-bottom: 2px;
        }
        .ec-nav-item::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 2px;
            background: var(--gold);
            transform: scaleY(0);
            transition: transform .3s;
        }
        .ec-nav-item:hover { color: var(--dark); background: var(--gold-bg); }
        .ec-nav-item:hover::before { transform: scaleY(1); }
        .ec-nav-item.active { color: var(--dark); background: var(--gold-bg); }
        .ec-nav-item.active::before { transform: scaleY(1); }
        .ec-nav-item svg { width: 15px; height: 15px; flex-shrink: 0; }

        /* Sidebar CTA at bottom */
        .ec-sidebar-cta {
            margin: auto 24px 28px;
            padding: 20px;
            background: var(--dark);
            position: relative;
            overflow: hidden;
        }
        .ec-sidebar-cta::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 100% 100% at 100% 100%, rgba(201,168,76,.15) 0%, transparent 60%);
            pointer-events: none;
        }
        .ec-sidebar-cta-label {
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
        }
        .ec-sidebar-cta-title {
            font-family: var(--serif);
            font-size: 18px;
            font-weight: 300;
            color: white;
            line-height: 1.2;
            margin-bottom: 14px;
        }
        .ec-sidebar-cta-title em { font-style: italic; color: var(--gold-lt); }
        .ec-sidebar-cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            background: var(--gold);
            color: var(--dark);
            font-family: var(--sans);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            transition: color .35s;
        }
        .ec-sidebar-cta-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--dark2);
            transform: translateX(-101%);
            transition: transform .4s cubic-bezier(.76,0,.24,1);
        }
        .ec-sidebar-cta-btn:hover { color: white; }
        .ec-sidebar-cta-btn:hover::before { transform: translateX(0); }
        .ec-sidebar-cta-btn span { position: relative; z-index: 1; }

        /* ── MAIN LAYOUT ── */
        .ec-shell {
            padding-top: var(--nav-h);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .ec-main {
            flex: 1;
        }
        .ec-content {
            padding: 40px 44px;
            max-width: 1320px;
        }

        /* Page header strip */
        .ec-page-header {
            padding: 32px 44px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
        }
        .ec-breadcrumb {
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ec-breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }
        .ec-breadcrumb a:hover { color: var(--gold); }
        .ec-page-title {
            font-family: var(--serif);
            font-size: clamp(28px, 3.5vw, 44px);
            font-weight: 300;
            line-height: 1.05;
            color: var(--dark);
        }
        .ec-page-title em { font-style: italic; color: var(--gold); }

        /* ── FOOTER ── */
        .ec-footer {
            background: var(--dark);
            padding: 56px 44px 32px;
            margin-top: 80px;
        }
        .ec-footer-inner {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            gap: 56px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            margin-bottom: 32px;
        }
        .ec-footer-brand {
            font-family: var(--serif);
            font-size: 32px;
            font-weight: 300;
            color: white;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        .ec-footer-brand span { color: var(--gold); }
        .ec-footer-tag {
            font-size: 11px;
            font-weight: 300;
            letter-spacing: 3px;
            color: rgba(255,255,255,.25);
            text-transform: uppercase;
            margin-bottom: 22px;
        }
        .ec-footer-col-title {
            font-size: 9px;
            font-weight: 400;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 20px;
        }
        .ec-footer-link {
            display: block;
            font-size: 13px;
            font-weight: 300;
            color: rgba(255,255,255,.4);
            text-decoration: none;
            margin-bottom: 10px;
            transition: color .3s, padding-left .3s;
        }
        .ec-footer-link:hover { color: rgba(255,255,255,.85); padding-left: 6px; }
        .ec-footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ec-footer-copy {
            font-size: 12px;
            font-weight: 300;
            color: rgba(255,255,255,.2);
        }

        /* ── WHATSAPP FLOAT ── */
        .wa-float {
            position: fixed;
            right: 28px; bottom: 28px;
            width: 50px; height: 50px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 6px 24px rgba(37,211,102,.3);
            transition: transform .3s ease, box-shadow .3s ease;
            z-index: 500;
        }
        .wa-float svg { width: 24px; height: 24px; fill: white; }
        .wa-float:hover {
            transform: scale(1.08) rotate(-5deg);
            box-shadow: 0 10px 32px rgba(37,211,102,.45);
        }

        /* ── REVEAL ── */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .75s ease, transform .75s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .ec-search { display: none; }
            .ec-footer-inner { grid-template-columns: 1fr; gap: 32px; }
            .ec-footer-bottom { flex-direction: column; gap: 8px; text-align: center; }
            .ec-content { padding: 32px 20px; }
            .ec-page-header { padding: 24px 20px 20px; }
        }
        @media (max-width: 640px) {
            .ec-user-info { display: none; }
            .ec-topnav-name { display: none; }
        }
    </style>
</head>
<body>

    <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    {{-- ── TOP NAV ── --}}
    <header class="ec-topnav">

        <button class="ec-hamburger" id="hamburgerBtn" aria-label="Abrir menú" onclick="toggleSidebar()">
            <span></span><span></span><span></span>
        </button>

        <a href="{{ route('dashboard') }}" class="ec-topnav-logo">
            <img src="{{ asset('images/Logo.jpg') }}" alt="Emma Spa">
            <span class="ec-topnav-name">Emma <span>Spa</span></span>
        </a>

        <div class="ec-topnav-spacer"></div>

        <div class="ec-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" placeholder="Buscar servicios, citas…">
        </div>

        <div class="ec-topnav-right">
            <button class="ec-notif-btn" title="Notificaciones">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 01-3.46 0"/>
                </svg>
                <span class="ec-notif-dot"></span>
            </button>

            <div class="ec-user-pill">
                <div class="ec-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="ec-user-info">
                    <span class="ec-user-name-top">{{ Auth::user()->name }}</span>
                    <span class="ec-user-role">Cliente</span>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="ec-logout-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Salir
                </button>
            </form>
        </div>

    </header>

    {{-- ── SIDEBAR ── --}}
    <aside class="ec-sidebar" id="sidebar">

        <div class="ec-sidebar-section">
            <div class="ec-sidebar-label">Principal</div>

            <a href="{{ route('dashboard') }}" class="ec-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                Inicio
            </a>
            <a href="{{ route('cliente.citas') }}" class="ec-nav-item {{ request()->routeIs('cliente.citas') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                Mis Citas
            </a>
            <a href="{{ route('cliente.reservar') }}" class="ec-nav-item {{ request()->routeIs('cliente.reservar') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                Reservar Cita
            </a>
        </div>

        <div class="ec-sidebar-section" style="margin-top: 20px;">
            <div class="ec-sidebar-label">Explorar</div>

            <a href="{{ route('cliente.servicios') }}" class="ec-nav-item {{ request()->routeIs('cliente.servicios') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                </svg>
                Servicios
            </a>
            <a href="{{ route('galeria.index') }}" class="ec-nav-item {{ request()->routeIs('galeria.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <polyline points="21 15 16 10 5 21"/>
                </svg>
                Galería
            </a>
            <a href="{{ route('cliente.productos') }}" class="ec-nav-item {{ request()->routeIs('cliente.productos') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
                Boutique
            </a>
        </div>

        <div class="ec-sidebar-section" style="margin-top: 20px; margin-bottom: 32px;">
            <div class="ec-sidebar-label">Cuenta</div>

            <a href="{{ route('profile.edit') }}" class="ec-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Mi Perfil
            </a>
        </div>

        <div class="ec-sidebar-cta">
            <div class="ec-sidebar-cta-label">Nueva cita</div>
            <div class="ec-sidebar-cta-title">¿Lista para<br><em>lucirte?</em></div>
            <a href="{{ route('cliente.reservar') }}" class="ec-sidebar-cta-btn">
                <span>Reservar ahora</span>
            </a>
        </div>

    </aside>

    {{-- Sidebar overlay --}}
    <div class="ec-sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- ── SHELL ── --}}
    <div class="ec-shell">
        <main class="ec-main">

            {{-- Page header (opcionalmente sobreescribible por cada vista) --}}
            @hasSection('page-header')
                <div class="ec-page-header">
                    @yield('page-header')
                </div>
            @endif

            <div class="ec-content">
                @yield('content')
            </div>

        </main>

        {{-- ── FOOTER ── --}}
        <footer class="ec-footer">
            <div class="ec-footer-inner">
                <div>
                    <div class="ec-footer-brand">Emma <span>Spa</span></div>
                    <div class="ec-footer-tag">Belleza · Bienestar · Confianza</div>
                </div>
                <div>
                    <div class="ec-footer-col-title">Servicios</div>
                    <a href="{{ route('cliente.servicios') }}" class="ec-footer-link">Uñas Artísticas</a>
                    <a href="{{ route('cliente.servicios') }}" class="ec-footer-link">Extensión de Pestañas</a>
                    <a href="{{ route('cliente.servicios') }}" class="ec-footer-link">Diseños Premium</a>
                    <a href="{{ route('cliente.productos') }}" class="ec-footer-link">Boutique Emma</a>
                </div>
                <div>
                    <div class="ec-footer-col-title">Acceso rápido</div>
                    <a href="{{ route('cliente.reservar') }}" class="ec-footer-link">Reservar cita</a>
                    <a href="{{ route('cliente.citas') }}" class="ec-footer-link">Mis citas</a>
                    <a href="{{ route('galeria.index') }}" class="ec-footer-link">Galería</a>
                    <a href="{{ route('profile.edit') }}" class="ec-footer-link">Mi perfil</a>
                </div>
            </div>
            <div class="ec-footer-bottom">
                <span class="ec-footer-copy">© {{ date('Y') }} Emma Spa. Todos los derechos reservados.</span>
                <span class="ec-footer-copy">Hecho con amor en Colombia 🇨🇴</span>
            </div>
        </footer>
    </div>

    {{-- WhatsApp flotante --}}
    <a href="https://wa.me/573219281720" target="_blank" class="wa-float" title="Escríbenos por WhatsApp">
        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 3C9.373 3 4 8.373 4 15c0 2.385.668 4.61 1.832 6.51L4 29l7.698-1.812A12.93 12.93 0 0016 28c6.627 0 12-5.373 12-12S22.627 3 16 3zm6.406 16.684c-.27.756-1.57 1.444-2.156 1.534-.552.085-1.245.12-2.008-.126-.464-.148-1.06-.346-1.822-.678-3.208-1.382-5.3-4.6-5.46-4.81-.16-.21-1.3-1.73-1.3-3.3s.82-2.34 1.11-2.66c.29-.32.63-.4.84-.4l.6.01c.19.01.45-.07.7.54l.9 2.18c.07.18.12.39.01.6l-.33.54-.5.57c-.17.18-.35.37-.15.73.2.35.89 1.47 1.91 2.38 1.31 1.17 2.41 1.53 2.76 1.7.35.17.55.14.75-.08l.72-.84c.2-.24.4-.18.66-.1l2.1.99c.31.14.51.21.58.32.07.11.07.65-.2 1.41z"/>
        </svg>
    </a>

    <script>
        // ── Cursor custom ──
        const cursor = document.getElementById('cursor');
        const ring   = document.getElementById('cursorRing');
        let mx = 0, my = 0, rx = 0, ry = 0;
        document.addEventListener('mousemove', e => {
            mx = e.clientX; my = e.clientY;
            cursor.style.left = mx + 'px';
            cursor.style.top  = my + 'px';
        });
        (function animRing() {
            rx += (mx - rx) * .12;
            ry += (my - ry) * .12;
            ring.style.left = rx + 'px';
            ring.style.top  = ry + 'px';
            requestAnimationFrame(animRing);
        })();
        document.querySelectorAll('a, button').forEach(el => {
            el.addEventListener('mouseenter', () => {
                cursor.style.width  = '14px';
                cursor.style.height = '14px';
                ring.style.width    = '50px';
                ring.style.height   = '50px';
                ring.style.borderColor = 'rgba(201,168,76,.6)';
            });
            el.addEventListener('mouseleave', () => {
                cursor.style.width  = '8px';
                cursor.style.height = '8px';
                ring.style.width    = '36px';
                ring.style.height   = '36px';
                ring.style.borderColor = 'rgba(201,168,76,.35)';
            });
        });

        // ── Sidebar toggle ──
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-open');
        }

        // ── Scroll reveal ──
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            });
        }, { threshold: 0.08 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>

</body>
</html>