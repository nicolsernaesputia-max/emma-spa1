@extends('layouts.admin')
 
@section('content')
 
<style>
    .ef-header {
        margin-bottom: 2rem;
    }
    .ef-eyebrow {
        font-size: .6rem;
        font-weight: 600;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: .35rem;
    }
    .ef-heading {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.9rem;
        font-weight: 400;
        color: #fff;
        line-height: 1.15;
    }
    .ef-heading span { color: var(--gold); font-style: italic; }
    .ef-heading-meta {
        font-size: .72rem;
        color: var(--muted);
        margin-top: .4rem;
    }
    .ef-heading-meta strong { color: rgba(255,255,255,.55); font-weight: 500; }
 
    /* Card */
    .ef-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: .75rem;
        padding: 2rem 2.25rem;
        max-width: 780px;
    }
 
    /* Grid */
    .ef-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.35rem 1.5rem;
    }
    .ef-full { grid-column: 1 / -1; }
 
    /* Field */
    .ef-label {
        display: block;
        font-size: .65rem;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: .5rem;
    }
    .ef-label span { color: var(--gold); margin-left: .15rem; }
 
    .ef-input,
    .ef-textarea {
        width: 100%;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: .45rem;
        padding: .72rem 1rem;
        font-size: .82rem;
        color: #fff;
        font-family: 'Inter', sans-serif;
        transition: border-color .2s, box-shadow .2s;
        outline: none;
    }
    .ef-input::placeholder, .ef-textarea::placeholder { color: rgba(255,255,255,.2); }
    .ef-input:focus, .ef-textarea:focus {
        border-color: rgba(201,169,110,.5);
        box-shadow: 0 0 0 3px rgba(201,169,110,.08);
    }
    .ef-textarea { resize: vertical; min-height: 88px; }
 
    /* Input with prefix */
    .ef-input-wrap { position: relative; }
    .ef-prefix {
        position: absolute;
        left: .9rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: .78rem;
        color: var(--gold);
        font-weight: 600;
        pointer-events: none;
    }
    .ef-input-wrap .ef-input { padding-left: 1.9rem; }
 
    /* Divider */
    .ef-divider {
        grid-column: 1 / -1;
        border: none;
        border-top: 1px solid var(--border);
        margin: .25rem 0;
    }
 
    /* Section label */
    .ef-section-label {
        grid-column: 1 / -1;
        font-size: .6rem;
        font-weight: 600;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: var(--muted);
        padding-bottom: .1rem;
    }
 
    /* Footer */
    .ef-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-top: 1.75rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
        flex-wrap: wrap;
    }
    .ef-footer-left { display: flex; align-items: center; gap: .5rem; }
 
    .ef-btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .65rem 1.2rem;
        background: transparent;
        border: 1px solid var(--border);
        border-radius: .45rem;
        font-size: .75rem;
        font-weight: 500;
        color: var(--muted);
        cursor: pointer;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        transition: border-color .2s, color .2s;
    }
    .ef-btn-cancel:hover { border-color: rgba(255,255,255,.18); color: rgba(255,255,255,.7); }
 
    .ef-btn-del {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .65rem 1.2rem;
        background: transparent;
        border: 1px solid rgba(192,57,43,.25);
        border-radius: .45rem;
        font-size: .75rem;
        font-weight: 500;
        color: #e07070;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: background .2s, border-color .2s;
    }
    .ef-btn-del:hover { background: rgba(192,57,43,.1); border-color: rgba(192,57,43,.45); }
    .ef-btn-del svg { width: .75rem; height: .75rem; }
 
    .ef-btn-submit {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .65rem 1.5rem;
        background: var(--gold);
        color: #0F0F0F;
        border: none;
        border-radius: .45rem;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: background .2s, transform .15s;
    }
    .ef-btn-submit:hover { background: #d4b07e; transform: translateY(-1px); }
    .ef-btn-submit svg { width: .8rem; height: .8rem; }
</style>
 
{{-- Header --}}
<div class="ef-header">
    <div class="ef-eyebrow">Catálogo / Productos</div>
    <h1 class="ef-heading">Editar <span>producto</span></h1>
    <p class="ef-heading-meta">Modificando: <strong>{{ $producto->nombre }}</strong></p>
</div>
 
<div class="ef-card">
    <form action="{{ route('productos.update', $producto->id) }}" method="POST">
        @csrf
        @method('PUT')
 
        <div class="ef-grid">
 
            {{-- Información --}}
            <div class="ef-section-label">Información del producto</div>
 
            <div class="ef-field ef-full">
                <label class="ef-label">Nombre <span>*</span></label>
                <input type="text" name="nombre" class="ef-input"
                       value="{{ old('nombre', $producto->nombre) }}" required>
            </div>
 
            <div class="ef-field ef-full">
                <label class="ef-label">Descripción</label>
                <textarea name="descripcion" class="ef-textarea">{{ old('descripcion', $producto->descripcion) }}</textarea>
            </div>
 
            <hr class="ef-divider">
 
            {{-- Precios --}}
            <div class="ef-section-label">Precios e inventario</div>
 
            <div class="ef-field">
                <label class="ef-label">Precio de compra <span>*</span></label>
                <div class="ef-input-wrap">
                    <span class="ef-prefix">$</span>
                    <input type="number" step="0.01" name="precio_compra" class="ef-input"
                           value="{{ old('precio_compra', $producto->precio_compra) }}" required>
                </div>
            </div>
 
            <div class="ef-field">
                <label class="ef-label">Precio de venta <span>*</span></label>
                <div class="ef-input-wrap">
                    <span class="ef-prefix">$</span>
                    <input type="number" step="0.01" name="precio_venta" class="ef-input"
                           value="{{ old('precio_venta', $producto->precio_venta) }}" required>
                </div>
            </div>
 
            <div class="ef-field">
                <label class="ef-label">Stock</label>
                <input type="number" name="stock" class="ef-input"
                       value="{{ old('stock', $producto->stock) }}">
            </div>
 
        </div>
 
        {{-- Footer --}}
        <div class="ef-footer">
            <div class="ef-footer-left">
                <a href="{{ route('productos.index') }}" class="ef-btn-cancel">Cancelar</a>
                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST"
                      style="display:inline"
                      onsubmit="return confirm('¿Eliminar permanentemente este producto?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="ef-btn-del">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                        </svg>
                        Eliminar
                    </button>
                </form>
            </div>
            <button type="submit" class="ef-btn-submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                Guardar cambios
            </button>
        </div>
 
    </form>
</div>
 
@endsection
 