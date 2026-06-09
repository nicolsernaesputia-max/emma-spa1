@extends('layouts.admin')

@section('content')

<style>
    .ef-eyebrow { font-size:.6rem; font-weight:600; letter-spacing:.18em; text-transform:uppercase; color:var(--gold); margin-bottom:.35rem; }
    .ef-heading { font-family:'Cormorant Garamond',serif; font-size:1.9rem; font-weight:400; color:#fff; line-height:1.15; margin-bottom:.3rem; }
    .ef-heading span { color:var(--gold); font-style:italic; }
    .ef-heading-meta { font-size:.72rem; color:var(--muted); margin-bottom:2rem; }
    .ef-heading-meta strong { color:rgba(255,255,255,.55); font-weight:500; }

    .ef-card { background:var(--surface); border:1px solid var(--border); border-radius:.75rem; padding:2rem 2.25rem; max-width:780px; }
    .ef-grid { display:grid; grid-template-columns:1fr 1fr; gap:1.35rem 1.5rem; }
    .ef-full { grid-column:1/-1; }
    .ef-section-label { grid-column:1/-1; font-size:.6rem; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--muted); }
    .ef-divider { grid-column:1/-1; border:none; border-top:1px solid var(--border); margin:.25rem 0; }

    .ef-label { display:block; font-size:.65rem; font-weight:600; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:.5rem; }
    .ef-label span { color:var(--gold); margin-left:.15rem; }
    .ef-input, .ef-textarea { width:100%; background:var(--surface2); border:1px solid var(--border); border-radius:.45rem; padding:.72rem 1rem; font-size:.82rem; color:#fff; font-family:'Inter',sans-serif; transition:border-color .2s,box-shadow .2s; outline:none; }
    .ef-input::placeholder, .ef-textarea::placeholder { color:rgba(255,255,255,.2); }
    .ef-input:focus, .ef-textarea:focus { border-color:rgba(201,169,110,.5); box-shadow:0 0 0 3px rgba(201,169,110,.08); }
    .ef-textarea { resize:vertical; min-height:80px; }

    .ef-footer { display:flex; align-items:center; justify-content:space-between; gap:.75rem; margin-top:1.75rem; padding-top:1.5rem; border-top:1px solid var(--border); flex-wrap:wrap; }
    .ef-footer-left { display:flex; align-items:center; gap:.5rem; }
    .ef-btn-cancel { display:inline-flex; align-items:center; padding:.65rem 1.2rem; background:transparent; border:1px solid var(--border); border-radius:.45rem; font-size:.75rem; font-weight:500; color:var(--muted); cursor:pointer; text-decoration:none; font-family:'Inter',sans-serif; transition:border-color .2s,color .2s; }
    .ef-btn-cancel:hover { border-color:rgba(255,255,255,.18); color:rgba(255,255,255,.7); }
    .ef-btn-del { display:inline-flex; align-items:center; gap:.4rem; padding:.65rem 1.2rem; background:transparent; border:1px solid rgba(192,57,43,.25); border-radius:.45rem; font-size:.75rem; font-weight:500; color:#e07070; cursor:pointer; font-family:'Inter',sans-serif; transition:background .2s,border-color .2s; }
    .ef-btn-del:hover { background:rgba(192,57,43,.1); border-color:rgba(192,57,43,.45); }
    .ef-btn-del svg { width:.75rem; height:.75rem; }
    .ef-btn-submit { display:inline-flex; align-items:center; gap:.45rem; padding:.65rem 1.5rem; background:var(--gold); color:#0F0F0F; border:none; border-radius:.45rem; font-size:.75rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; cursor:pointer; font-family:'Inter',sans-serif; transition:background .2s,transform .15s; }
    .ef-btn-submit:hover { background:#d4b07e; transform:translateY(-1px); }
    .ef-btn-submit svg { width:.8rem; height:.8rem; }
</style>

<div class="ef-eyebrow">Catálogo / Proveedores</div>
<h1 class="ef-heading">Editar <span>proveedor</span></h1>
<p class="ef-heading-meta">Modificando: <strong>{{ $proveedor->nombre }}</strong></p>

<div class="ef-card">
    <form action="{{ route('proveedores.update', $proveedor->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="ef-grid">

            <div class="ef-section-label">Información general</div>

            <div class="ef-full">
                <label class="ef-label">Nombre <span>*</span></label>
                <input type="text" name="nombre" class="ef-input" value="{{ old('nombre', $proveedor->nombre) }}" required>
            </div>

            <div>
                <label class="ef-label">Persona de contacto</label>
                <input type="text" name="contacto" class="ef-input" value="{{ old('contacto', $proveedor->contacto) }}">
            </div>

            <div>
                <label class="ef-label">Teléfono</label>
                <input type="text" name="telefono" class="ef-input" value="{{ old('telefono', $proveedor->telefono) }}">
            </div>

            <div>
                <label class="ef-label">Correo electrónico</label>
                <input type="email" name="email" class="ef-input" value="{{ old('email', $proveedor->email) }}">
            </div>

            <div>
                <label class="ef-label">Dirección</label>
                <input type="text" name="direccion" class="ef-input" value="{{ old('direccion', $proveedor->direccion) }}">
            </div>

            <hr class="ef-divider">
            <div class="ef-section-label">Notas adicionales</div>

            <div class="ef-full">
                <label class="ef-label">Observaciones</label>
                <textarea name="notas" class="ef-textarea">{{ old('notas', $proveedor->notas) }}</textarea>
            </div>

        </div>
        <div class="ef-footer">
            <div class="ef-footer-left">
                <a href="{{ route('proveedores.index') }}" class="ef-btn-cancel">Cancelar</a>
                <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar permanentemente este proveedor?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="ef-btn-del">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                        Eliminar
                    </button>
                </form>
            </div>
            <button type="submit" class="ef-btn-submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Guardar cambios
            </button>
        </div>
    </form>
</div>

@endsection