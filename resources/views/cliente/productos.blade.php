@extends('layouts.cliente')

@section('content')

<style>

.shop-header{
    margin-bottom:60px;
}

.shop-subtitle{
    color:#c9a84c;
    font-size:11px;
    letter-spacing:4px;
    text-transform:uppercase;
    margin-bottom:15px;
}

.shop-title{
    font-family:'Cormorant Garamond',serif;
    font-size:60px;
    font-weight:300;
    color:#111;
    line-height:1;
}

.shop-description{
    margin-top:15px;
    color:#888;
}

.products-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:35px;
}

.product-card{
    background:white;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    transition:.4s;
}

.product-card:hover{
    transform:translateY(-10px);
    box-shadow:0 25px 55px rgba(0,0,0,.15);
}

.product-image{
    height:240px;
    background:linear-gradient(135deg,#111,#222);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:90px;
    color:#c9a84c;
    transition:.4s;
}

.product-card:hover .product-image{
    transform:scale(1.03);
}

.product-body{
    padding:30px;
}

.product-name{
    font-family:'Cormorant Garamond',serif;
    font-size:34px;
    color:#111;
    margin-bottom:15px;
}

.product-description{
    color:#777;
    line-height:1.8;
    font-size:14px;
}

.product-footer{
    margin-top:25px;
}

.product-price{
    color:#c9a84c;
    font-size:30px;
    font-weight:600;
}

.product-stock{
    color:#999;
    font-size:13px;
    margin-top:5px;
}

.add-cart-btn{
    margin-top:25px;
    width:100%;
    border:none;
    background:#c9a84c;
    color:white;
    padding:18px;
    border-radius:18px;
    cursor:pointer;
    position:relative;
    overflow:hidden;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:2px;
}

.add-cart-btn::before{
    content:'';
    position:absolute;
    inset:0;
    background:#111;
    transform:translateX(-100%);
    transition:.4s;
}

.add-cart-btn:hover::before{
    transform:translateX(0);
}

.add-cart-btn span{
    position:relative;
    z-index:2;
}

.empty-card{
    background:white;
    padding:70px;
    border-radius:30px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.empty-title{
    font-family:'Cormorant Garamond',serif;
    font-size:48px;
    font-weight:300;
    color:#111;
}

.empty-text{
    margin-top:20px;
    color:#888;
    line-height:1.8;
}

</style>


<div class="shop-header">

    <div class="shop-subtitle">
        Emma Collection
    </div>

    <div class="shop-title">
        Boutique Emma
    </div>

    <div class="shop-description">
        Productos profesionales para uñas y belleza seleccionados especialmente para ti.
    </div>

</div>


<div class="products-grid">

@forelse($productos as $producto)

<div class="product-card">

    <div class="product-image">
        ✨
    </div>

    <div class="product-body">

        <div class="product-name">
            {{ $producto->nombre }}
        </div>

        <div class="product-description">
            {{ $producto->descripcion }}
        </div>

        <div class="product-footer">

            <div class="product-price">
                ${{ number_format($producto->precio_venta,0,',','.') }}
            </div>

            <div class="product-stock">
                📦 Stock disponible: {{ $producto->stock }}
            </div>

        </div>

        <button class="add-cart-btn">

            <span>
                Agregar al carrito
            </span>

        </button>

    </div>

</div>

@empty

<div class="empty-card">

    <div class="empty-title">
        No hay productos registrados
    </div>

    <div class="empty-text">
        Próximamente añadiremos nuevos productos exclusivos para Emma Spa.
    </div>

</div>

@endforelse

</div>

@endsection