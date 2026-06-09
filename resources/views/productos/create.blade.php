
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
    .ef-field {}
    .ef-label {
        display: block;
        font-size: .65rem;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: .5rem;
    }
    .ef-label span {
        color: var(--gold);
        margin-left: .15rem;
    }
 
    .ef-input,
    .ef-select,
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
        appearance: none;
        -webkit-appearance: none;
    }
    .ef-input::placeholder,
    .ef-textarea::placeholder { color: rgba(255,255,255,.2); }
    .ef-input:focus,
    .ef-select:focus,
    .ef-textarea:focus {
        border-color: rgba(201,169,110,.5);
        box-shadow: 0 0 0 3px rgba(201,169,110,.08);
    }
 
    .ef-textarea { resize: vertical; min-height: 88px; }
 
    /* Select arrow */
    .ef-select-wrap { position: relative; }
    .ef-select-wrap::after {
        content: '';
        position: absolute;
        right: .9rem;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 5px solid var(--muted);
        pointer-events: none;
    }
 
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
        justify-content: flex-end;
        gap: .75rem;
        margin-top: 1.75rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
    }
 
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
    <h1 class="ef-heading">Registrar <span>nuevo producto</span></h1>
</div>
 
<div class="ef-card">
    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
 
        <div class="ef-grid">
 
            {{-- Clasificación --}}
            <div class="ef-section-label">Clasificación</div>
 
            <div class="ef-field">
                <label class="ef-label">Categoría <span>*</span></label>
                <div class="ef-select-wrap">
                    <select name="categoria_id" class="ef-select" required>
                        <option value="" disabled selected>Seleccionar…</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}"
                                {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
 
            <div class="ef-field">
                <label class="ef-label">Proveedor <span>*</span></label>
                <div class="ef-select-wrap">
                    <select name="proveedor_id" class="ef-select" required>
                        <option value="" disabled selected>Seleccionar…</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}"
                                {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                                {{ $proveedor->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
 
            <hr class="ef-divider">
 
            {{-- Información --}}
            <div class="ef-section-label">Información del producto</div>
 
            <div class="ef-field ef-full">
                <label class="ef-label">Nombre <span>*</span></label>
                <input type="text" name="nombre" class="ef-input"
                       placeholder="Ej. Crema hidratante premium"
                       value="{{ old('nombre') }}" required>
            </div>
 
            <div class="ef-field ef-full">
                <label class="ef-label">Descripción</label>
                <textarea name="descripcion" class="ef-textarea"
                          placeholder="Describe el producto brevemente…">{{ old('descripcion') }}</textarea>
            </div>
 
            <hr class="ef-divider">
 
            {{-- Precios --}}
            <div class="ef-section-label">Precios e inventario</div>
 
            <div class="ef-field">
                <label class="ef-label">Precio de compra <span>*</span></label>
                <div class="ef-input-wrap">
                    <span class="ef-prefix">$</span>
                    <input type="number" step="0.01" name="precio_compra" class="ef-input"
                           placeholder="0.00" value="{{ old('precio_compra') }}" required>
                </div>
            </div>
 
            <div class="ef-field">
                <label class="ef-label">Precio de venta <span>*</span></label>
                <div class="ef-input-wrap">
                    <span class="ef-prefix">$</span>
                    <input type="number" step="0.01" name="precio_venta" class="ef-input"
                           placeholder="0.00" value="{{ old('precio_venta') }}" required>
                </div>
            </div>
 
            <div class="ef-field">
                <label class="ef-label">Stock inicial</label>
                <input type="number" name="stock" class="ef-input"
                       placeholder="0" value="{{ old('stock', 0) }}">
            </div>
 
        </div>
 
        {{-- Footer --}}
        <div class="ef-footer">
            <a href="{{ route('productos.index') }}" class="ef-btn-cancel">Cancelar</a>
            <button type="submit" class="ef-btn-submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                Guardar producto
            </button>
        </div>
 
    </form>
</div>
 
@endsection
 