@extends('layouts.app')

@section('content')

<div class="container">

```
<h2>Detalle Producto</h2>

<div class="card">

    <div class="card-body">

        <h4>{{ $producto->nombre }}</h4>

        <p>{{ $producto->descripcion }}</p>

        <p>
            <strong>Categoría:</strong>
            {{ $producto->categoria->nombre }}
        </p>

        <p>
            <strong>Proveedor:</strong>
            {{ $producto->proveedor->nombre }}
        </p>

        <p>
            <strong>Precio Compra:</strong>
            ${{ $producto->precio_compra }}
        </p>

        <p>
            <strong>Precio Venta:</strong>
            ${{ $producto->precio_venta }}
        </p>

        <p>
            <strong>Stock:</strong>
            {{ $producto->stock }}
        </p>

        <a href="{{ route('productos.index') }}"
           class="btn btn-secondary">
            Volver
        </a>

    </div>

</div>
```

</div>

@endsection
