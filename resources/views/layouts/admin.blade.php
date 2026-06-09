<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Emma Spa</title>
 
    @vite(['resources/css/app.css', 'resources/js/app.js'])
 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
 
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
 
        :root {
            --gold:      #C9A96E;
            --gold-lt:   rgba(201,169,110,.15);
            --gold-dk:   #9a7540;
            --ink:       #0F0F0F;
            --surface:   #161616;
            --surface2:  #1E1E1E;
            --surface3:  #252525;
            --border:    rgba(255,255,255,.07);
            --muted:     rgba(255,255,255,.35);
            --text:      rgba(255,255,255,.85);
            --cream:     #F9F5F0;
            --rule-lt:   #E8E0D6;
            --sidebar-w: 260px;
        }
 
        html, body { height: 100%; }
 
        body {
            font-family: 'Inter', sans-serif;
            background: #111;
            color: var(--text);
        }
 
        /* ── SIDEBAR ── */
        .ea-sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }
 
        /* Brand */
        .ea-brand {
            padding: 1.75rem 1.5rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: .9rem;
        }
        .ea-brand-logo {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid rgba(201,169,110,.3);
            flex-shrink: 0;
        }
        .ea-brand-texts {}
        .ea-brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.15rem;
            font-weight: 500;
            color: #fff;
            line-height: 1.1;
        }
        .ea-brand-sub {
            font-size: .62rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--gold);
            margin-top: .15rem;
        }
 
        /* User chip */
        .ea-user-chip {
            margin: 1.1rem 1.25rem;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: .6rem;
            padding: .8rem 1rem;
            display: flex;
            align-items: center;
            gap: .7rem;
        }
        .ea-user-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gold);
            flex-shrink: 0;
            box-shadow: 0 0 6px rgba(201,169,110,.6);
        }
        .ea-user-info {}
        .ea-user-label {
            font-size: .6rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .ea-user-name {
            font-size: .82rem;
            font-weight: 600;
            color: #fff;
            margin-top: .1rem;
        }
        .ea-user-role {
            font-size: .65rem;
            color: var(--gold);
            margin-top: .1rem;
            letter-spacing: .06em;
        }
 
        /* Nav */
        .ea-nav {
            padding: 0 1rem;
            flex: 1;
        }
        .ea-nav-section {
            font-size: .6rem;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--muted);
            padding: 1.25rem .5rem .4rem;
        }
        .ea-nav-link {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .65rem .8rem;
            border-radius: .5rem;
            text-decoration: none;
            font-size: .8rem;
            font-weight: 400;
            color: var(--muted);
            transition: background .2s, color .2s;
            position: relative;
            margin-bottom: 1px;
        }
        .ea-nav-link svg {
            width: .95rem;
            height: .95rem;
            flex-shrink: 0;
            transition: opacity .2s;
        }
        .ea-nav-link:hover {
            background: var(--surface3);
            color: rgba(255,255,255,.75);
        }
        .ea-nav-link.active {
            background: var(--gold-lt);
            color: var(--gold);
            font-weight: 500;
        }
        .ea-nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 18%; bottom: 18%;
            width: 2px;
            background: var(--gold);
            border-radius: 0 2px 2px 0;
        }
 
        /* Logout */
        .ea-logout-wrap {
            padding: 1rem;
            border-top: 1px solid var(--border);
        }
        .ea-logout-btn {
            display: flex;
            align-items: center;
            gap: .6rem;
            width: 100%;
            padding: .65rem .85rem;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: .5rem;
            font-size: .75rem;
            font-weight: 500;
            color: var(--muted);
            cursor: pointer;
            text-align: left;
            transition: border-color .2s, color .2s, background .2s;
            font-family: 'Inter', sans-serif;
        }
        .ea-logout-btn:hover {
            border-color: rgba(192,57,43,.4);
            color: #e07070;
            background: rgba(192,57,43,.06);
        }
        .ea-logout-btn svg { width: .85rem; height: .85rem; flex-shrink: 0; }
 
        /* ── TOPBAR ── */
        .ea-topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: 60px;
            background: rgba(17,17,17,.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 90;
        }
        .ea-topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .75rem;
            color: var(--muted);
        }
        .ea-topbar-breadcrumb span {
            color: rgba(255,255,255,.6);
            font-weight: 500;
        }
        .ea-topbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        .ea-topbar-date {
            font-size: .68rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .ea-topbar-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--gold);
            border: 1px solid rgba(201,169,110,.25);
            border-radius: 2rem;
            padding: .3rem .75rem;
        }
        .ea-topbar-badge::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--gold);
        }
 
        /* ── MAIN ── */
        .ea-main {
            margin-left: var(--sidebar-w);
            padding-top: 60px;
            min-height: 100vh;
            background: #111;
        }
        .ea-content {
            padding: 2rem 2.5rem;
        }
 
        /* Scrollbar */
        .ea-sidebar::-webkit-scrollbar { width: 3px; }
        .ea-sidebar::-webkit-scrollbar-track { background: transparent; }
        .ea-sidebar::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }
 
        @media (max-width: 1024px) {
            :root { --sidebar-w: 0px; }
            .ea-sidebar { transform: translateX(-260px); }
            .ea-topbar { left: 0; }
            .ea-main { margin-left: 0; }
        }
    </style>
</head>
<body>
 
<div style="display:flex; min-height:100vh;">
 
    {{-- ── SIDEBAR ── --}}
    <aside class="ea-sidebar">
 
        {{-- Brand --}}
        <div class="ea-brand">
            <img src="{{ asset('images/Logo.jpg') }}" alt="Emma Spa" class="ea-brand-logo">
            <div class="ea-brand-texts">
                <div class="ea-brand-name">Emma Spa</div>
                <div class="ea-brand-sub">Administración</div>
            </div>
        </div>
 
        {{-- User --}}
        <div class="ea-user-chip">
            <div class="ea-user-dot"></div>
            <div class="ea-user-info">
                <div class="ea-user-label">Sesión activa</div>
                <div class="ea-user-name">{{ Auth::user()->name }}</div>
                <div class="ea-user-role">Administrador</div>
            </div>
        </div>
 
        {{-- Nav --}}
        <nav class="ea-nav">
            <div class="ea-nav-section">General</div>
 
            <a href="{{ route('dashboard') }}"
               class="ea-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                Dashboard
            </a>
 
            <a href="{{ route('users.index') }}"
               class="ea-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>
                </svg>
                Usuarios
            </a>
 
            <a href="{{ route('clientes.index') }}"
               class="ea-nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Clientes
            </a>
 
            <div class="ea-nav-section">Catálogo</div>
 
            <a href="{{ route('categorias.index') }}"
               class="ea-nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/>
                    <line x1="8" y1="18" x2="21" y2="18"/>
                    <line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/>
                    <line x1="3" y1="18" x2="3.01" y2="18"/>
                </svg>
                Categorías
            </a>
 
            <a href="{{ route('productos.index') }}"
               class="ea-nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
                Productos
            </a>
 
            <a href="{{ route('servicios.index') }}"
               class="ea-nav-link {{ request()->routeIs('servicios.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                </svg>
                Servicios
            </a>
 
            <a href="{{ route('proveedores.index') }}"
               class="ea-nav-link {{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <rect x="1" y="3" width="15" height="13" rx="1"/>
                    <path d="M16 8h4l3 5v3h-7V8z"/>
                    <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
                </svg>
                Proveedores
            </a>
 
            <div class="ea-nav-section">Operaciones</div>
 
            <a href="{{ route('citas.index') }}"
               class="ea-nav-link {{ request()->routeIs('citas.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                Citas
            </a>
 
            <a href="{{ route('ventas.index') }}"
               class="ea-nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <line x1="12" y1="1" x2="12" y2="23"/>
                    <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                </svg>
                Ventas
            </a>
        </nav>
 
        {{-- Logout --}}
        <div class="ea-logout-wrap">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="ea-logout-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Cerrar sesión
                </button>
            </form>
        </div>
 
    </aside>
 
    {{-- ── MAIN ── --}}
    <div class="ea-main" style="flex:1;">
 
        {{-- Topbar --}}
        <header class="ea-topbar">
            <div class="ea-topbar-breadcrumb">
                Emma Spa
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
                <span>Panel administrativo</span>
            </div>
            <div class="ea-topbar-right">
                <span class="ea-topbar-date">{{ now()->locale('es')->isoFormat('D MMM YYYY') }}</span>
                <div class="ea-topbar-badge">{{ Auth::user()->name }}</div>
            </div>
        </header>
 
        {{-- Content --}}
        <main class="ea-content">
            @yield('content')
        </main>
 
    </div>
 
</div>
 
</body>
</html>
 