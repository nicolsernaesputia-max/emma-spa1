@extends('layouts.admin')

@section('content')

<style>
    .ef-eyebrow { font-size:.6rem; font-weight:600; letter-spacing:.18em; text-transform:uppercase; color:var(--gold); margin-bottom:.35rem; }
    .ef-heading { font-family:'Cormorant Garamond',serif; font-size:1.9rem; font-weight:400; color:#fff; line-height:1.15; margin-bottom:2rem; }
    .ef-heading span { color:var(--gold); font-style:italic; }

    .ef-card { background:var(--surface); border:1px solid var(--border); border-radius:.75rem; padding:2rem 2.25rem; max-width:620px; }
    .ef-grid { display:grid; grid-template-columns:1fr; gap:1.35rem; }
    .ef-section-label { font-size:.6rem; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--muted); }

    .ef-label { display:block; font-size:.65rem; font-weight:600; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:.5rem; }
    .ef-label span { color:var(--gold); margin-left:.15rem; }
    .ef-input, .ef-textarea { width:100%; background:var(--surface2); border:1px solid var(--border); border-radius:.45rem; padding:.72rem 1rem; font-size:.82rem; color:#fff; font-family:'Inter',sans-serif; transition:border-color .2s,box-shadow .2s; outline:none; }
    .ef-input::placeholder, .ef-textarea::placeholder { color:rgba(255,255,255,.2); }
    .ef-input:focus, .ef-textarea:focus { border-color:rgba(201,169,110,.5); box-shadow:0 0 0 3px rgba(201,169,110,.08); }
    .ef-textarea { resize:vertical; min-height:80px; }

    .ef-footer { display:flex; align-items:center; justify-content:flex-end; gap:.75rem; margin-top:1.75rem; padding-top:1.5rem; border-top:1px solid var(--border); }
    .ef-btn-cancel { display:inline-flex; align-items:center; padding:.65rem 1.2rem; background:transparent; border:1px solid var(--border); border-radius:.45rem; font-size:.75rem; font-weight:500; color:var(--muted); cursor:pointer; text-decoration:none; font-family:'Inter',sans-serif; transition:border-color .2s,color .2s; }
    .ef-btn-cancel:hover { border-color:rgba(255,255,255,.18); color:rgba(255,255,255,.7); }
    .ef-btn-submit { display:inline-flex; align-items:center; gap:.45rem; padding:.65rem 1.5rem; background:var(--gold); color:#0F0F0F; border:none; border-radius:.45rem; font-size:.75rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; cursor:pointer; font-family:'Inter',sans-serif; transition:background .2s,transform .15s; }
    .ef-btn-submit:hover { background:#d4b07e; transform:translateY(-1px); }
    .ef-btn-submit svg { width:.8rem; height:.8rem; }
</style>

<div class="ef-eyebrow">Catálogo / Categorías</div>
<h1 class="ef-heading">Crear <span>categoría</span></h1>

<div class="ef-card">
    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf
        <div class="ef-grid">
            <div>
                <label class="ef-label">Nombre <span>*</span></label>
                <input type="text" name="nombre" class="ef-input" placeholder="Ej. Tratamientos faciales" value="{{ old('nombre') }}" required>
            </div>
            <div>
                <label class="ef-label">Descripción</label>
                <textarea name="descripcion" class="ef-textarea" placeholder="Describe brevemente esta categoría…">{{ old('descripcion') }}</textarea>
            </div>
        </div>
        <div class="ef-footer">
            <a href="{{ route('categorias.index') }}" class="ef-btn-cancel">Cancelar</a>
            <button type="submit" class="ef-btn-submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Guardar categoría
            </button>
        </div>
    </form>
</div>

@endsection