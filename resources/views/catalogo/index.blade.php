
@extends('layouts.app')

@section('titulo', 'Catálogo | LETRAS & MÁS')

@section('contenido')

<style>
    .catalogo {
        max-width: 1250px;
        margin: 35px auto;
        padding: 0 22px 55px;
        color: #38251f;
    }

    .catalogo-encabezado {
        background: linear-gradient(120deg, #54232d, #783744);
        color: #fff8ed;
        padding: 42px 35px;
        border-radius: 18px;
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
    }

    .catalogo-encabezado small {
        color: #e5c58b;
        letter-spacing: 3px;
        font-weight: 700;
    }

    .catalogo-encabezado h1 {
        font-family: Georgia, serif;
        font-size: clamp(30px, 5vw, 43px);
        margin: 12px 0;
    }

    .catalogo-encabezado p {
        color: #f2e5dc;
        margin: 0;
        max-width: 600px;
        line-height: 1.7;
    }

    .catalogo-titulo {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
        margin-bottom: 22px;
    }

    .catalogo-titulo h2 {
        font-family: Georgia, serif;
        color: #54232d;
        font-size: 27px;
        margin: 5px 0;
    }

    .catalogo-titulo span {
        color: #a17b48;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .catalogo-cantidad {
        color: #806d62;
        font-size: 14px;
    }

    .catalogo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 23px;
    }

    .producto-card {
        background: #fffdf9;
        border: 1px solid #eadfd2;
        border-radius: 14px;
        overflow: hidden;
        transition: transform .25s, box-shadow .25s;
    }

    .producto-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(75, 38, 35, .12);
    }

    .producto-imagen {
        height: 220px;
        background: #f3ece3;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .producto-imagen img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .producto-sin-imagen {
        color: #a88d72;
        font-family: Georgia, serif;
        font-size: 17px;
        text-align: center;
        padding: 20px;
    }

    .producto-info {
        padding: 19px;
    }

    .producto-categoria {
        color: #a17b48;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .producto-info h3 {
        color: #54232d;
        font-family: Georgia, serif;
        font-size: 19px;
        margin: 9px 0;
    }

    .producto-descripcion {
        color: #796b63;
        font-size: 13px;
        line-height: 1.6;
        min-height: 42px;
    }

    .producto-pie {
        border-top: 1px solid #eee5db;
        margin-top: 15px;
        padding-top: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .producto-precio {
        color: #702d3b;
        font-size: 21px;
        font-weight: 800;
    }

    .producto-stock {
        font-size: 11px;
        color: #557451;
        background: #edf4e9;
        padding: 6px 9px;
        border-radius: 20px;
    }

    .producto-agotado {
        color: #a33b36;
        background: #f9e9e5;
    }

    .catalogo-vacio {
        background: #fffdf9;
        border: 1px dashed #d8c5b0;
        border-radius: 15px;
        text-align: center;
        padding: 55px 20px;
        color: #806d62;
        grid-column: 1 / -1;
    }

    .catalogo-vacio h3 {
        color: #54232d;
        font-family: Georgia, serif;
        font-size: 23px;
    }

    @media (max-width: 600px) {
        .catalogo {
            padding-left: 14px;
            padding-right: 14px;
        }

        .catalogo-encabezado {
            padding: 30px 22px;
        }

        .catalogo-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .producto-imagen {
            height: 155px;
        }

        .producto-info {
            padding: 12px;
        }

        .producto-info h3 {
            font-size: 16px;
        }

        .producto-precio {
            font-size: 17px;
        }

        .producto-stock {
            font-size: 10px;
        }
    }

    @media (max-width: 360px) {
        .catalogo-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<
<div class="catalogo">

    <section class="catalogo-encabezado">
        <small>LETRAS & MÁS · NUESTROS PRODUCTOS</small>
        <h1>Descubre nuestro catálogo</h1>
        <p>
            Explora nuestros productos y encuentra todo lo que necesitas
            para estudiar, crear y disfrutar.
        </p>
    </section>

    <div class="catalogo-titulo">
        <div>
            <span>CONOCE NUESTRA COLECCIÓN</span>
            <h2>Todos los productos</h2>
        </div>

        <div class="catalogo-cantidad">
            {{ $productos->count() }} productos
        </div>
    </div>

    <section class="catalogo-grid">

        @forelse ($productos as $producto)

            <article class="producto-card">

                <div class="producto-imagen">

                    @if ($producto->imagen)
                        <img
                            src="{{ asset('storage/' . $producto->imagen) }}"
                            alt="{{ $producto->nombre }}"
                            loading="lazy"
                        >
                    @else
                        <div class="producto-sin-imagen producto-art producto-art--{{ \Illuminate\Support\Str::slug($producto->nombre) }}">
                            <div class="producto-art-marco">
                                <span class="producto-art-icono" aria-hidden="true"></span>
                                <span class="producto-art-marca">LETRAS & MÁS</span>
                                <span class="producto-art-lema">IDEAS QUE INSPIRAN</span>
                            </div>
                        </div>
                    @endif

                </div>

                <div class="producto-info">

                    <span class="producto-categoria">
                        {{ str_replace('_', ' ', $producto->categoria) }}
                    </span>

                    <h3>{{ $producto->nombre }}</h3>

                    <p class="producto-descripcion">
                        {{ $producto->descripcion ?: 'Conoce este producto de LETRAS & MÁS.' }}
                    </p>

                    <div class="producto-pie">

                        <span class="producto-precio">
                            S/ {{ number_format($producto->precio, 2) }}
                        </span>

                        @if ($producto->stock > 0)
                            <span class="producto-stock">
                                Disponible
                            </span>
                        @else
                            <span class="producto-stock producto-agotado">
                                Agotado
                            </span>
                        @endif

                    </div>

                </div>
            </article>

        @empty

            <div class="catalogo-vacio">
                <h3>Próximamente encontrarás nuestros productos</h3>
                <p>Estamos preparando nuestro catálogo. Vuelve pronto.</p>
            </div>

        @endforelse

    </section>

</div>

@endsection
