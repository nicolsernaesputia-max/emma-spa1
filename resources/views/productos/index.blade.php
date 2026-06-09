@extends('layouts.admin')
 
@section('content')
 
<style>
    .ep-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .ep-heading-group {}
    .ep-eyebrow {
        font-size: .6rem;
        font-weight: 600;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: .35rem;
    }
    .ep-heading {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.9rem;
        font-weight: 400;
        color: #fff;
        line-height: 1.15;
    }
    .ep-heading span {
        color: var(--gold);
        font-style: italic;
    }
 
    /* New button */
    .ep-btn-new {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .65rem 1.3rem;
        background: var(--gold);
        color: #0F0F0F;
        font-size: .75rem;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        text-decoration: none;
        border-radius: .45rem;
        transition: background .2s, transform .15s;
        flex-shrink: 0;
    }
    .ep-btn-new:hover {
        background: #d4b07e;
        transform: translateY(-1px);
    }
    .ep-btn-new svg { width: .85rem; height: .85rem; }
 
    /* Alert */
    .ep-alert {
        display: flex;
        align-items: center;
        gap: .75rem;
        background: rgba(88,166,90,.1);
        border: 1px solid rgba(88,166,90,.25);
        border-radius: .5rem;
        padding: .85rem 1.1rem;
        font-size: .8rem;
        color: #7ddb7f;
        margin-bottom: 1.5rem;
    }
    .ep-alert svg { width: 1rem; height: 1rem; flex-shrink: 0; }
 
    /* Table card */
    .ep-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: .75rem;
        overflow: hidden;
    }
 
    /* Table */
    .ep-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .78rem;
    }
    .ep-table thead tr {
        background: var(--surface2);
        border-bottom: 1px solid var(--border);
    }
    .ep-table th {
        padding: .85rem 1.15rem;
        text-align: left;
        font-size: .6rem;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--muted);
        white-space: nowrap;
    }
    .ep-table td {
        padding: .95rem 1.15rem;
        color: var(--text);
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }
    .ep-table tbody tr:last-child td { border-bottom: none; }
    .ep-table tbody tr:hover td { background: rgba(255,255,255,.02); }
 
    /* ID pill */
    .ep-id {
        display: inline-block;
        font-size: .65rem;
        font-weight: 600;
        color: var(--muted);
        background: var(--surface3);
        border-radius: .3rem;
        padding: .15rem .5rem;
        letter-spacing: .05em;
    }
 
    /* Product name */
    .ep-name {
        font-weight: 500;
        color: #fff;
    }
 
    /* Tag: category / supplier */
    .ep-tag {
        display: inline-block;
        font-size: .65rem;
        padding: .2rem .6rem;
        border-radius: 2rem;
        background: var(--gold-lt);
        color: var(--gold);
        font-weight: 500;
        letter-spacing: .04em;
        border: 1px solid rgba(201,169,110,.18);
    }
 
    /* Price */
    .ep-price {
        font-family: 'Cormorant Garamond', serif;
        font-size: .95rem;
        font-weight: 500;
        color: #fff;
    }
    .ep-price-label {
        font-size: .6rem;
        color: var(--muted);
        letter-spacing: .06em;
    }
 
    /* Stock */
    .ep-stock-ok  { color: #7ddb7f; font-weight: 600; }
    .ep-stock-low { color: #e0a060; font-weight: 600; }
    .ep-stock-out { color: #e07070; font-weight: 600; }
 
    /* Actions */
    .ep-actions { display: flex; align-items: center; gap: .45rem; }
 
    .ep-btn {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .38rem .72rem;
        border-radius: .4rem;
        font-size: .68rem;
        font-weight: 500;
        letter-spacing: .04em;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: background .18s, color .18s, border-color .18s;
        background: transparent;
        font-family: 'Inter', sans-serif;
        white-space: nowrap;
    }
    .ep-btn svg { width: .75rem; height: .75rem; }
 
    .ep-btn-view {
        color: rgba(255,255,255,.55);
        border-color: var(--border);
    }
    .ep-btn-view:hover {
        color: #fff;
        border-color: rgba(255,255,255,.2);
        background: var(--surface3);
    }
    .ep-btn-edit {
        color: var(--gold);
        border-color: rgba(201,169,110,.25);
    }
    .ep-btn-edit:hover {
        background: var(--gold-lt);
        border-color: rgba(201,169,110,.4);
    }
    .ep-btn-del {
        color: #e07070;
        border-color: rgba(192,57,43,.2);
    }
    .ep-btn-del:hover {
        background: rgba(192,57,43,.1);
        border-color: rgba(192,57,43,.4);
    }
 
    /* Empty */
    .ep-empty {
        text-align: center;
        padding: 3.5rem 2rem;
        color: var(--muted);
        font-size: .82rem;
    }
    .ep-empty svg {
        width: 2.5rem;
        height: 2.5rem;
        margin: 0 auto .75rem;
        opacity: .3;
        display: block;
    }
</style>
 
{{-- Header --}}
<div class="ep-header">
    <div class="ep-heading-group">
        <div class="ep-eyebrow">Catálogo</div>
        <h1 class="ep-heading">Gestión de <span>Productos</span></h1>
    </div>
    <a href="{{ route('productos.create') }}" class="ep-btn-new">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Nuevo producto
    </a>
</div>
 
{{-- Flash --}}
@if(session('success'))
<div class="ep-alert">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
        <polyline points="22 4 12 14.01 9 11.01"/>
    </svg>
    {{ session('success') }}
</div>
@endif
 
{{-- Table --}}
<div class="ep-card">
    <table class="ep-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Proveedor</th>
                <th>P. Compra</th>
                <th>P. Venta</th>
                <th>Stock</th>
                <th style="width:170px">Acciones</th>
            </tr>
        </thead>
        <tbody>
        @forelse($productos as $producto)
            <tr>
                <td><span class="ep-id">{{ $producto->id }}</span></td>
                <td><span class="ep-name">{{ $producto->nombre }}</span></td>
                <td><span class="ep-tag">{{ $producto->categoria->nombre }}</span></td>
                <td><span class="ep-tag">{{ $producto->proveedor->nombre }}</span></td>
                <td>
                    <div class="ep-price-label">Compra</div>
                    <div class="ep-price">${{ number_format($producto->precio_compra, 2) }}</div>
                </td>
                <td>
                    <div class="ep-price-label">Venta</div>
                    <div class="ep-price">${{ number_format($producto->precio_venta, 2) }}</div>
                </td>
                <td>
                    @if($producto->stock > 10)
                        <span class="ep-stock-ok">{{ $producto->stock }}</span>
                    @elseif($producto->stock > 0)
                        <span class="ep-stock-low">{{ $producto->stock }}</span>
                    @else
                        <span class="ep-stock-out">Sin stock</span>
                    @endif
                </td>
                <td>
                    <div class="ep-actions">
                        <a href="{{ route('productos.show', $producto->id) }}" class="ep-btn ep-btn-view">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            Ver
                        </a>
                        <a href="{{ route('productos.edit', $producto->id) }}" class="ep-btn ep-btn-edit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                            Editar
                        </a>
                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST"
                              style="display:inline"
                              onsubmit="return confirm('¿Eliminar este producto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ep-btn ep-btn-del">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                    <path d="M10 11v6M14 11v6"/>
                                </svg>
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">
                    <div class="ep-empty">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 01-8 0"/>
                        </svg>
                        No hay productos registrados aún.
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
 
@endsection