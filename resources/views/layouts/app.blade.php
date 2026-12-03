
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'LETRAS & MÁS')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            color: #263238;
        }

        header {
            background: #17365d;
            color: white;
            padding: 22px 8%;
        }

        header h1 {
            font-size: 27px;
            margin-bottom: 5px;
        }

        header p {
            color: #dce6f1;
            font-size: 14px;
        }

        nav {
            background: #102944;
            padding: 14px 8%;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 25px;
            font-size: 14px;
        }

        nav a:hover {
            color: #f4c542;
        }

        main {
            width: 84%;
            max-width: 1200px;
            margin: 35px auto;
            min-height: 400px;
        }

        footer {
            background: #17365d;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <header>
        <h1>LETRAS & MÁS</h1>
        <p>Librería, útiles escolares y mucho más</p>
    </header>

    <nav>
        <a href="{{ route('inicio') }}">Inicio</a>
    </nav>

    <main>
        @yield('contenido')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} LETRAS & MÁS. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
