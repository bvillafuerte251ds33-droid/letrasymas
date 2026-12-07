
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | LETRAS & MÁS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --vino: #542b32;
            --vino-oscuro: #321d22;
            --dorado: #c49a55;
            --crema: #f7f3eb;
            --texto: #302a27;
            --gris: #817973;
            --blanco: #ffffff;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background:
                radial-gradient(circle at 10% 10%, #eee3d2 0, transparent 32%),
                radial-gradient(circle at 90% 90%, #e9dfd1 0, transparent 30%),
                var(--crema);
            font-family: 'DM Sans', sans-serif;
            color: var(--texto);
        }

        .contenedor {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--blanco);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(55, 35, 30, .15);
        }

        /* PANEL IZQUIERDO */

        .panel-marca {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            color: white;
            background:
                linear-gradient(145deg, rgba(50, 29, 34, .97), rgba(91, 43, 51, .96));
        }

        .panel-marca::before,
        .panel-marca::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(196, 154, 85, .19);
            border-radius: 50%;
        }

        .panel-marca::before {
            width: 450px;
            height: 450px;
            right: -220px;
            top: 80px;
        }

        .panel-marca::after {
            width: 340px;
            height: 340px;
            right: -165px;
            top: 135px;
        }

        .marca {
            position: relative;
            z-index: 2;
        }

        .marca-nombre {
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            letter-spacing: 1px;
        }

        .marca-nombre span {
            color: var(--dorado);
        }

        .marca-linea {
            width: 48px;
            height: 3px;
            background: var(--dorado);
            margin-top: 16px;
        }

        .contenido-marca {
            position: relative;
            z-index: 2;
            margin-top: 35px;
        }

        .etiqueta {
            color: #d8b879;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .contenido-marca h1 {
            max-width: 380px;
            margin-top: 20px;
            font-family: 'Playfair Display', serif;
            font-size: 43px;
            line-height: 1.2;
            font-weight: 600;
        }

        .contenido-marca p {
            max-width: 350px;
            margin-top: 20px;
            color: #ded1cc;
            font-size: 14px;
            line-height: 1.9;
        }

        /* LIBROS DECORATIVOS */

        .libros {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: end;
            justify-content: center;
            height: 145px;
            margin: 25px 0;
            gap: 9px;
        }

        .libro {
            position: relative;
            width: 58px;
            border-radius: 5px 8px 4px 4px;
            box-shadow: 5px 8px 15px rgba(0, 0, 0, .2);
            border-left: 5px solid rgba(255,255,255,.13);
        }

        .libro::before {
            content: "";
            position: absolute;
            left: 9px;
            right: 9px;
            top: 13px;
            height: 1px;
            background: rgba(255,255,255,.4);
        }

        .libro::after {
            content: "";
            position: absolute;
            left: 9px;
            right: 9px;
            bottom: 13px;
            height: 1px;
            background: rgba(255,255,255,.4);
        }

        .libro:nth-child(1) {
            height: 105px;
            background: #a66d54;
            transform: rotate(-7deg);
        }

        .libro:nth-child(2) {
            height: 133px;
            background: #c39a57;
        }

        .libro:nth-child(3) {
            height: 115px;
            background: #64776b;
            transform: rotate(5deg);
        }

        .libro:nth-child(4) {
            height: 125px;
            background: #80505a;
            transform: rotate(-3deg);
        }

        .frase {
            position: relative;
            z-index: 2;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,.17);
            color: #d7c9c1;
            font-size: 12px;
            letter-spacing: .5px;
        }

        /* PANEL DERECHO */

        .panel-login {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 65px 65px;
        }

        .bienvenida {
            margin-bottom: 35px;
        }

        .bienvenida small {
            color: #a17a3d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .bienvenida h2 {
            margin-top: 12px;
            color: var(--texto);
            font-family: 'Playfair Display', serif;
            font-size: 35px;
        }

        .bienvenida p {
            margin-top: 10px;
            color: var(--gris);
            font-size: 13px;
            line-height: 1.7;
        }

        .campo {
            margin-bottom: 22px;
        }

        .campo label {
            display: block;
            margin-bottom: 9px;
            color: #48403b;
            font-size: 12px;
            font-weight: 700;
        }

        .campo input {
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid #e5ded5;
            border-radius: 8px;
            outline: none;
            background: #fcfbf9;
            color: var(--texto);
            font-family: inherit;
            font-size: 13px;
            transition: .25s;
        }

        .campo input:focus {
            border-color: var(--dorado);
            background: white;
            box-shadow: 0 0 0 4px rgba(196, 154, 85, .12);
        }

        .campo input::placeholder {
            color: #aaa29b;
        }

        .opciones {
            display: flex;
            align-items: center;
            margin: 5px 0 26px;
        }

        .recordar {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #756d66;
            font-size: 12px;
            cursor: pointer;
        }

        .recordar input {
            accent-color: var(--vino);
        }

        .boton {
            width: 100%;
            height: 51px;
            border: none;
            border-radius: 8px;
            background: var(--vino);
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
            cursor: pointer;
            transition: .25s;
        }

        .boton:hover {
            background: var(--vino-oscuro);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(84, 43, 50, .2);
        }

        .error-general {
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #f0c9c5;
            border-radius: 8px;
            background: #fff5f3;
            color: #a13e35;
            font-size: 12px;
        }

        .error-campo {
            margin-top: 7px;
            color: #bd4138;
            font-size: 11px;
        }

        .volver {
            display: block;
            margin-top: 27px;
            text-align: center;
            color: #92703d;
            font-size: 12px;
            text-decoration: none;
        }

        .volver:hover {
            text-decoration: underline;
        }

        .pie {
            margin-top: 45px;
            text-align: center;
            color: #aaa19a;
            font-size: 10px;
        }

        @media (max-width: 800px) {
            .contenedor {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .panel-marca {
                min-height: 270px;
                padding: 30px;
            }

            .contenido-marca {
                margin-top: 35px;
            }

            .contenido-marca h1 {
                font-size: 30px;
            }

            .contenido-marca p {
                font-size: 12px;
            }

            .libros {
                display: none;
            }

            .frase {
                margin-top: 25px;
            }

            .panel-login {
                padding: 40px 30px;
            }

            .pie {
                margin-top: 30px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 12px;
            }

            .panel-login {
                padding: 35px 22px;
            }

            .bienvenida h2 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

    <main class="contenedor">

        <section class="panel-marca">

            <div class="marca">
                <div class="marca-nombre">
                    LETRAS <span>& MÁS</span>
                </div>
                <div class="marca-linea"></div>
            </div>

            <div class="contenido-marca">
                <span class="etiqueta">Un mundo por descubrir</span>

                <h1>Cada libro abre una nueva historia.</h1>

                <p>
                    Encuentra tus libros favoritos, materiales de estudio
                    y todo lo que necesitas para dejar volar tu creatividad.
                </p>
            </div>

            <div class="libros" aria-hidden="true">
                <div class="libro"></div>
                <div class="libro"></div>
                <div class="libro"></div>
                <div class="libro"></div>
            </div>

            <div class="frase">
                LECTURA · APRENDIZAJE · CREATIVIDAD
            </div>

        </section>

        <section class="panel-login">

            <div class="bienvenida">
                <small>Acceso a tu cuenta</small>
                <h2>¡Bienvenido!</h2>
                <p>
                    Inicia sesión para continuar disfrutando
                    de la experiencia LETRAS & MÁS.
                </p>
            </div>

            @if ($errors->any())
                <div class="error-general">
                    No se pudo iniciar sesión. Revisa los datos ingresados.
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="campo">
                    <label for="email">CORREO ELECTRÓNICO</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="tucorreo@ejemplo.com"
                        autocomplete="username"
                        required
                        autofocus
                    >

                    @error('email')
                        <p class="error-campo">{{ $message }}</p>
                    @enderror
                </div>

                <div class="campo">
                    <label for="password">CONTRASEÑA</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >

                    @error('password')
                        <p class="error-campo">{{ $message }}</p>
                    @enderror
                </div>

                <div class="opciones">
                    <label class="recordar">
                        <input type="checkbox" name="recordar" value="1">
                        Mantener mi sesión iniciada
                    </label>
                </div>

                <button type="submit" class="boton">
                    INGRESAR A MI CUENTA
                </button>

            </form>

            
            </a>

            <div class="pie">
                © {{ date('Y') }} LETRAS & MÁS · TODOS LOS DERECHOS RESERVADOS
            </div>

        </section>

    </main>

</body>
</html>
