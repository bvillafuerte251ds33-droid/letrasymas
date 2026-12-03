
@extends('layouts.app')

@section('titulo', 'Inicio | LETRAS & MÁS')

@section('contenido')

    <section style="background: white; padding: 45px 35px; border-radius: 12px; box-shadow: 0 3px 12px rgba(0,0,0,0.07);">

        <h2 style="color: #17365d; font-size: 30px; margin-bottom: 15px;">
            ¡Bienvenido a LETRAS & MÁS!
        </h2>

        <p style="font-size: 16px; line-height: 1.8; color: #54616d; max-width: 750px;">
            Tu espacio ideal para encontrar útiles escolares, artículos de librería,
            materiales de estudio y productos para cada momento.
        </p>

        <div style="margin-top: 30px; display: flex; gap: 18px; flex-wrap: wrap;">

            <div style="background: #edf3fa; padding: 22px; border-radius: 10px; flex: 1; min-width: 200px;">
                <h3 style="color: #17365d; margin-bottom: 8px;">Útiles escolares</h3>
                <p style="color: #54616d;">Todo lo necesario para estudiar y aprender.</p>
            </div>

            <div style="background: #edf3fa; padding: 22px; border-radius: 10px; flex: 1; min-width: 200px;">
                <h3 style="color: #17365d; margin-bottom: 8px;">Artículos de librería</h3>
                <p style="color: #54616d;">Materiales para organizar, escribir y crear.</p>
            </div>

            <div style="background: #edf3fa; padding: 22px; border-radius: 10px; flex: 1; min-width: 200px;">
                <h3 style="color: #17365d; margin-bottom: 8px;">Mucho más</h3>
                <p style="color: #54616d;">Encuentra productos para diferentes necesidades.</p>
            </div>

        </div>

    </section>

@endsection
