```blade
@extends('layouts.app')

@section('titulo', 'Inicio | LETRAS & MÁS')

@section('contenido')

<section class="hero-libreria">
    <div class="hero-contenido">
        <span class="hero-etiqueta">LIBRERÍA · PAPELERÍA · CREATIVIDAD</span>

        <h1>Las mejores ideas<br>comienzan aquí.</h1>

        <p>
            En LETRAS & MÁS encontrarás todo lo que necesitas
            para estudiar, trabajar, leer y dejar volar tu creatividad.
        </p>

        <div class="hero-botones">
            <a href="{{ route('catalogo.index') }}" class="btn-catalogo">
                VER CATÁLOGO
                <span>→</span>
            </a>
        </div>
    </div>

    <div class="hero-decoracion">
        <div class="libro-grande">
            <span>LETRAS</span>
            <strong>& MÁS</strong>
            <small>IDEAS QUE INSPIRAN</small>
        </div>
        <div class="circulo-decorativo"></div>
        <span class="decoracion-texto">INSPIRA · APRENDE · CREA</span>
    </div>
</section>

<section class="seccion-categorias" id="categorias">
    <div class="seccion-titulo">
        <div>
            <span class="subtitulo-dorado">LO QUE ENCONTRARÁS</span>
            <h2>Un espacio para cada idea</h2>
        </div>
        <p>Todo lo que necesitas, en un solo lugar.</p>
    </div>

    <div class="categorias-grid">

        <article class="categoria-card">
            <div class="categoria-numero">01</div>
            <div class="categoria-icono">✎</div>
            <h3>Útiles escolares</h3>
            <p>Cuadernos, lápices, colores y materiales para aprender.</p>
            <span class="categoria-linea"></span>
        </article>

        <article class="categoria-card">
            <div class="categoria-numero">02</div>
            <div class="categoria-icono">▤</div>
            <h3>Libros y lectura</h3>
            <p>Historias, conocimientos y nuevas ideas por descubrir.</p>
            <span class="categoria-linea"></span>
        </article>

        <article class="categoria-card">
            <div class="categoria-numero">03</div>
            <div class="categoria-icono">✧</div>
            <h3>Material de oficina</h3>
            <p>Organización y herramientas para tus actividades diarias.</p>
            <span class="categoria-linea"></span>
        </article>

    </div>
</section>

<section class="franja-inferior">
    <div>
        <span class="subtitulo-dorado">LETRAS & MÁS</span>
        <h2>Tu creatividad merece los mejores materiales.</h2>
    </div>
</section>

@endsection
```