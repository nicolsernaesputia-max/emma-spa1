@extends('layouts.admin')

@section('content')

<style>
    .ep-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:2rem; gap:1rem; flex-wrap:wrap; }
    .ep-eyebrow { font-size:.6rem; font-weight:600; letter-spacing:.18em; text-transform:uppercase; color:var(--gold); margin-bottom:.35rem; }
    .ep-heading { font-family:'Cormorant Garamond',serif; font-size:1.9rem; font-weight:400; color:#fff; line-height:1.15; }
    .ep-heading span { color:var(--gold); font-style:italic; }

    .ep-btn-new { display:inline-flex; align-items:center; gap:.5rem; padding:.65rem 1.3rem; background:var(--gold); color:#0F0F0F; font-size:.75rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; text-decoration:none; border-radius:.45rem; transition:background .2s,transform .15s; flex-shrink:0; }
    .ep-btn-new:hover { background:#d4b07e; transform:translateY(-1px); }
    .ep-btn-new svg { width:.85rem; height:.85rem; }

    .ep-alert { display:flex; align-items:center; gap:.75rem; background:rgba(88,166,90,.1); border:1px solid rgba(88,166,90,.25); border-radius:.5rem; padding:.85rem 1.1rem; font-size:.8rem; color:#7ddb7f; margin-bottom:1.5rem; }

    .ep-card { background:var(--surface); border:1px solid var(--border); border-radius:.75rem; overflow:hidden; }
    .ep-table { width:100%; border-collapse:collapse; font-size:.78rem; }
    .ep-table thead tr { background:var(--surface2); border-bottom:1px solid var(--border); }
    .ep-table th { padding:.85rem 1.15rem; text-align:left; font-size:.6rem; font-weight:600; letter-spacing:.14em; text-transform:uppercase; color:var(--muted); white-space:nowrap; }
    .ep-table td { padding:.95rem 1.15rem; color:var(--text); border-bottom:1px solid var(--border); vertical-align:middle; }
    .ep-table tbody tr:last-child td { border-bottom:none; }
    .ep-table tbody tr:hover td { background:rgba(255,255,255,.02); }

    .ep-id { display:inline-block; font-size:.65rem; font-weight:600; color:var(--muted); background:var(--surface3); border-radius:.3rem; padding:.15rem .5rem; }
    .ep-name { font-weight:500; color:#fff; }
    .ep-muted { font-size:.75rem; color:var(--muted); }
    .ep-price { font-family:'Cormorant Garamond',serif; font-size:.95rem; font-weight:500; color:#fff; }

    .ep-status { display:inline-block; font-size:.63rem; padding:.2rem .6rem; border-radius:2rem; font-weight:500; border:1px solid; letter-spacing:.04em; }
    .ep-status-ok { color:#7ddb7f; background:rgba(88,166,90,.1); border-color:rgba(88,166,90,.25); }
    .ep-status-pending { color:#e0a060; background:rgba(224,160,96,.08); border-color:rgba(224,160,96,.2); }
    .ep-status-cancel { color:#e07070; background:rgba(192,57,43,.08); border-color:rgba(192,57,43,.2); }

    .ep-actions { display:flex; align-items:center; gap:.45rem; }
    .ep-btn { display:inline-flex; align-items:center; gap:.3rem; padding:.38rem .72rem; border-radius:.4rem; font-size:.68rem; font-weight:500; text-decoration:none; cursor:pointer; border:1px solid transparent; transition:background .18s,color .18s,border-color .18s; background:transparent; font-family:'Inter',sans-serif; white-space:nowrap; }
    .ep-btn svg { width:.75rem; height:.75rem; }
    .ep-btn-view { color:rgba(255,255,255,.55); border-color:var(--border); }
    .ep-btn-view:hover { color:#fff; border-color:rgba(255,255,255,.2); background:var(--surface3); }
    .ep-btn-del { color:#e07070; border-color:rgba(192,57,43,.2); }
    .ep-btn-del:hover { background:rgba(192,57,43,.1); border-color:rgba(192,57,43,.4); }

    .ep-empty { text-align:center; padding:3.5rem 2rem; color:var(--muted); font-size:.82rem; }
    .ep-empty svg { width:2.5rem; height:2.5rem; margin:0 auto .75rem; opacity:.3; display:block; }
</style>

<div class="ep-header">
    <div>
        <div class="ep-eyebrow">Operaciones</div>
        <h1 class="ep-heading">Gestión de <span>Ventas</span></h1>
    </div>
    <a href="{{ route('ventas.create') }}" class="ep-btn-new">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Nueva venta
    </a>
</div>

@if(session('success'))
<div class="ep-alert">{{ session('success') }}</div>
@endif

<div class="ep-card">
    <table class="ep-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Estado</th>
                <th style="width:140px">Acciones</th>
            </tr>
        </thead>
        <tbody>
        @forelse($ventas as $venta)
            <tr>
                <td><span class="ep-id">{{ $venta->id }}</span></td>
                <td><span class="ep-name">{{ $venta->cliente->nombre ?? '—' }}</span></td>
                <td><span class="ep-muted">{{ $venta->created_at->format('d/m/Y') }}</span></td>
                <td><span class="ep-price">${{ number_format($venta->total, 2) }}</span></td>
                <td>
                    @php $estado = $venta->estado ?? 'completada'; @endphp
                    <span class="ep-status {{ $estado === 'completada' ? 'ep-status-ok' : ($estado === 'pendiente' ? 'ep-status-pending' : 'ep-status-cancel') }}">
                        {{ ucfirst($estado) }}
                    </span>
                </td>
                <td>
                    <div class="ep-actions">
                        <a href="{{ route('ventas.show', $venta->id) }}" class="ep-btn ep-btn-view">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            Ver
                        </a>
                        <form action="{{ route('ventas.destroy', $venta->id) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar venta?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="ep-btn ep-btn-del">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">
                <div class="ep-empty">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                    No hay ventas registradas aún.
                </div>
            </td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection