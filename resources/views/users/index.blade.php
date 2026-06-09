@extends('layouts.admin')

@section('content')

<style>
    .ep-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:2rem; gap:1rem; flex-wrap:wrap; }
    .ep-eyebrow { font-size:.6rem; font-weight:600; letter-spacing:.18em; text-transform:uppercase; color:var(--gold); margin-bottom:.35rem; }
    .ep-heading { font-family:'Cormorant Garamond',serif; font-size:1.9rem; font-weight:400; color:#fff; line-height:1.15; }
    .ep-heading span { color:var(--gold); font-style:italic; }
    .ep-sub { font-size:.75rem; color:var(--muted); margin-top:.3rem; }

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
    .ep-email { font-size:.75rem; color:var(--muted); }

    .ep-role { display:inline-block; font-size:.63rem; padding:.2rem .6rem; border-radius:2rem; background:var(--gold-lt); color:var(--gold); font-weight:500; border:1px solid rgba(201,169,110,.18); letter-spacing:.04em; }
    .ep-role-none { background:rgba(255,255,255,.04); color:var(--muted); border-color:var(--border); }

    .ep-avatar { width:30px; height:30px; border-radius:50%; background:var(--gold-lt); border:1px solid rgba(201,169,110,.25); display:inline-flex; align-items:center; justify-content:center; font-size:.7rem; font-weight:700; color:var(--gold); letter-spacing:.03em; flex-shrink:0; }

    .ep-user-cell { display:flex; align-items:center; gap:.75rem; }

    .ep-actions { display:flex; align-items:center; gap:.45rem; }
    .ep-btn { display:inline-flex; align-items:center; gap:.3rem; padding:.38rem .72rem; border-radius:.4rem; font-size:.68rem; font-weight:500; text-decoration:none; cursor:pointer; border:1px solid transparent; transition:background .18s,color .18s,border-color .18s; background:transparent; font-family:'Inter',sans-serif; white-space:nowrap; }
    .ep-btn svg { width:.75rem; height:.75rem; }
    .ep-btn-edit { color:var(--gold); border-color:rgba(201,169,110,.25); }
    .ep-btn-edit:hover { background:var(--gold-lt); border-color:rgba(201,169,110,.4); }
    .ep-btn-del { color:#e07070; border-color:rgba(192,57,43,.2); }
    .ep-btn-del:hover { background:rgba(192,57,43,.1); border-color:rgba(192,57,43,.4); }

    .ep-empty { text-align:center; padding:3.5rem 2rem; color:var(--muted); font-size:.82rem; }
    .ep-empty svg { width:2.5rem; height:2.5rem; margin:0 auto .75rem; opacity:.3; display:block; }
</style>

<div class="ep-header">
    <div>
        <div class="ep-eyebrow">Sistema</div>
        <h1 class="ep-heading">Gestión de <span>Usuarios</span></h1>
        <p class="ep-sub">Administra los usuarios registrados en el sistema.</p>
    </div>
    <a href="{{ route('users.create') }}" class="ep-btn-new">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Nuevo usuario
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
                <th>Usuario</th>
                <th>Correo</th>
                <th>Rol</th>
                <th style="width:140px">Acciones</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td><span class="ep-id">{{ $user->id }}</span></td>
                <td>
                    <div class="ep-user-cell">
                        <div class="ep-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                        <span class="ep-name">{{ $user->name }}</span>
                    </div>
                </td>
                <td><span class="ep-email">{{ $user->email }}</span></td>
                <td>
                    @if($user->role)
                        <span class="ep-role">{{ $user->role->name }}</span>
                    @else
                        <span class="ep-role ep-role-none">Sin rol</span>
                    @endif
                </td>
                <td>
                    <div class="ep-actions">
                        <a href="{{ route('users.edit', $user) }}" class="ep-btn ep-btn-edit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Editar
                        </a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar usuario?')">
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
            <tr><td colspan="5">
                <div class="ep-empty">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                    No hay usuarios registrados aún.
                </div>
            </td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection