
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'LETRAS & MÁS')</title>

    <style>
        :root {
            --fondo: #11100f;
            --superficie: #1d1a17;
            --superficie-hover: #29241f;
            --dorado: #d6b56d;
            --dorado-claro: #ead19b;
            --texto: #f2ede4;
            --texto-suave: #bdb09d;
            --borde: #40382e;
            --verde: #65b98b;
            --rojo: #e47c75;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--fondo);
            color: var(--texto);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: #191614;
            padding: 25px 7%;
            border-bottom: 2px solid var(--dorado);
        }

        header h1 {
            color: var(--dorado-claro);
            font-family: Georgia, serif;
            font-size: 30px;
            letter-spacing: 2px;
            margin-bottom: 3px;
        }

        header p {
            color: var(--texto-suave);
            font-size: 13px;
            letter-spacing: 1px;
        }

        nav {
            background: #211d19;
            padding: 13px 7%;
            border-bottom: 1px solid var(--borde);
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        nav a {
            color: #d6c8b0;
            text-decoration: none;
            font-size: 13px;
            padding: 8px 15px;
            border-radius: 6px;
            transition: .2s;
        }

        nav a:hover {
            background: #383027;
            color: var(--dorado-claro);
        }

        main {
            width: 90%;
            max-width: 1250px;
            margin: 38px auto;
            flex: 1;
        }

        footer {
            background: #191614;
            color: var(--texto-suave);
            text-align: center;
            padding: 20px;
            border-top: 1px solid var(--borde);
            font-size: 12px;
        }

        a {
            color: var(--dorado-claro);
        }

        input, select, textarea {
            background: #171513;
            color: var(--texto);
            border: 1px solid var(--borde);
            border-radius: 7px;
            padding: 11px 13px;
            font: inherit;
            width: 100%;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--dorado);
            box-shadow: 0 0 0 2px #d6b56d25;
        }

        button {
            border: none;
            border-radius: 7px;
            padding: 10px 19px;
            background: var(--dorado);
            color: #211a12;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            transition: .2s;
        }

        button:hover {
            background: var(--dorado-claro);
            transform: translateY(-1px);
        }

        .aviso-ok {
            background: #183126;
            color: #a9e1c0;
            border-left: 4px solid var(--verde);
            padding: 14px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .aviso-error {
            background: #351e1d;
            color: #ffc0ba;
            border-left: 4px solid var(--rojo);
            padding: 14px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .acciones {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* ENCABEZADO DE CLIENTES */
        .encabezado-pacientes {
            margin-bottom: 25px;
        }

        .encabezado-pacientes h1,
        main h1 {
            color: var(--dorado-claro);
            font-family: Georgia, serif;
            font-size: 27px;
            margin-bottom: 7px;
        }

        .encabezado-pacientes p {
            color: var(--texto-suave);
            font-size: 14px;
        }

        /* TABLA */
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
        }

        thead {
            background: #29231c;
        }

        th {
            color: var(--dorado-claro);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .7px;
            text-align: left;
            padding: 16px 18px;
            border-bottom: 1px solid var(--dorado);
        }

        td {
            color: var(--texto);
            font-size: 13px;
            padding: 15px 18px;
            border-bottom: 1px solid var(--borde);
        }

        tbody tr {
            transition: background .2s;
        }

        tbody tr:hover {
            background: var(--superficie-hover);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        td a {
            color: var(--dorado-claro);
            text-decoration: none;
            font-weight: 600;
        }

        td a:hover {
            color: white;
            text-decoration: underline;
        }

        /* PAGINACIÓN */
        .paginacion-clientes {
            margin-top: 22px;
            display: flex;
            justify-content: flex-end;
        }

        .paginacion-controles {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pagina-boton {
            display: inline-block;
            padding: 8px 13px;
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 6px;
            color: var(--dorado-claro);
            text-decoration: none;
            font-size: 12px;
        }

        .pagina-boton:hover {
            background: var(--dorado);
            color: #211a12;
        }

        .pagina-boton.deshabilitado {
            opacity: .4;
            cursor: not-allowed;
        }

        .pagina-estado {
            color: var(--texto-suave);
            font-size: 12px;
        }

        @media (max-width: 750px) {
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        @media (max-width: 650px) {
            header {
                padding: 22px 5%;
            }

            header h1 {
                font-size: 25px;
            }

            nav {
                padding: 10px 4%;
                gap: 4px;
            }

            nav a {
                padding: 8px 10px;
            }

            main {
                width: 94%;
                margin: 22px auto;
            }
        }
/* PORTADA PROFESIONAL */
.hero-libreria {
    min-height: 390px;
    display: grid;
    grid-template-columns: 1.2fr .8fr;
    align-items: center;
    background: linear-gradient(115deg, #211d19, #151310);
    border: 1px solid #40382e;
    border-radius: 13px;
    overflow: hidden;
    position: relative;
    margin-bottom: 55px;
}

.hero-contenido {
    padding: 55px;
    position: relative;
    z-index: 2;
}

.hero-etiqueta,
.subtitulo-dorado {
    color: #d6b56d;
    font-size: 10px;
    letter-spacing: 2.5px;
    font-weight: 700;
}

.hero-contenido h1 {
    font-family: Georgia, serif;
    font-size: clamp(35px, 4vw, 51px);
    line-height: 1.13;
    color: #ead19b;
    margin: 22px 0;
}

.hero-contenido p {
    color: #bdb09d;
    font-size: 14px;
    max-width: 490px;
    line-height: 1.9;
}

.hero-botones {
    display: flex;
    align-items: center;
    gap: 13px;
    flex-wrap: wrap;
    margin-top: 27px;
}

.btn-dorado,
.btn-secundario {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 12px 17px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.btn-dorado {
    background: #d6b56d;
    color: #211a12;
}

.btn-dorado:hover {
    background: #ead19b;
    transform: translateY(-2px);
}

.btn-secundario {
    border: 1px solid #574a36;
    color: #ead19b;
}

.btn-secundario:hover {
    background: #30291f;
}

.hero-decoracion {
    min-height: 390px;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle, #493a24 0%, #211d19 48%, #191614 75%);
    overflow: hidden;
}

.libro-grande {
    width: 185px;
    height: 245px;
    background: linear-gradient(135deg, #b18c4c, #705329);
    border: 5px solid #d6b56d;
    box-shadow: 15px 18px 35px #0009, inset 8px 0 12px #4a351b;
    transform: rotate(-8deg);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: #211a12;
    position: relative;
    z-index: 2;
}

.libro-grande span {
    font-family: Georgia, serif;
    font-size: 27px;
    letter-spacing: 2px;
}

.libro-grande strong {
    font-family: Georgia, serif;
    font-size: 35px;
}

.libro-grande small {
    font-size: 8px;
    letter-spacing: 2px;
    margin-top: 20px;
}

.circulo-decorativo {
    position: absolute;
    width: 290px;
    height: 290px;
    border: 1px solid #d6b56d55;
    border-radius: 50%;
}

.decoracion-texto {
    position: absolute;
    bottom: 22px;
    color: #bdb09d;
    font-size: 9px;
    letter-spacing: 3px;
}

.seccion-categorias {
    margin-bottom: 50px;
}

.seccion-titulo {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 20px;
    margin-bottom: 23px;
}

.seccion-titulo h2 {
    color: #ead19b;
    font-family: Georgia, serif;
    font-size: 27px;
    margin-top: 7px;
}

.seccion-titulo > p {
    color: #bdb09d;
    font-size: 12px;
}

.categorias-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.categoria-card {
    background: #1d1a17;
    border: 1px solid #40382e;
    border-radius: 9px;
    padding: 25px;
    min-height: 205px;
    position: relative;
    transition: .25s;
}

.categoria-card:hover {
    border-color: #d6b56d;
    background: #29241f;
    transform: translateY(-4px);
}

.categoria-numero {
    color: #766548;
    font-size: 11px;
    letter-spacing: 2px;
}

.categoria-icono {
    color: #d6b56d;
    font-family: Georgia, serif;
    font-size: 31px;
    margin: 12px 0;
}

.categoria-card h3 {
    color: #ead19b;
    font-family: Georgia, serif;
    font-size: 17px;
    margin-bottom: 8px;
}

.categoria-card p {
    color: #bdb09d;
    font-size: 12px;
    line-height: 1.8;
}

.categoria-linea {
    display: block;
    width: 35px;
    height: 2px;
    background: #d6b56d;
    margin-top: 18px;
}

.franja-inferior {
    background: #211d19;
    border: 1px solid #40382e;
    border-left: 3px solid #d6b56d;
    border-radius: 9px;
    padding: 25px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.franja-inferior h2 {
    color: #ead19b;
    font-family: Georgia, serif;
    font-size: 20px;
    margin-top: 6px;
}

@media (max-width: 800px) {
    .hero-libreria {
        grid-template-columns: 1fr;
    }

    .hero-contenido {
        padding: 35px 25px;
    }

    .hero-decoracion {
        min-height: 280px;
    }

    .categorias-grid {
        grid-template-columns: 1fr;
    }

    .seccion-titulo,
    .franja-inferior {
        align-items: flex-start;
        flex-direction: column;
    }
}

/* ===== HERRAMIENTAS DE CLIENTES ===== */

.clientes-herramientas {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    flex-wrap: wrap;
    margin: 25px 0;
}

.formulario-busqueda {
    flex: 1;
    min-width: 280px;
    background: linear-gradient(145deg, #211d19, #191614);
    border: 1px solid #40382e;
    border-radius: 10px;
    padding: 17px;
}

.formulario-busqueda label {
    display: block;
    color: #ead19b;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .7px;
    margin-bottom: 10px;
}

.busqueda-grupo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.busqueda-grupo input {
    flex: 1;
    min-width: 100px;
    height: 43px;
    background: #11100f;
    color: #f2ede4;
    border: 1px solid #51432e;
    border-radius: 7px;
    padding: 0 14px;
    font-size: 12px;
}

.busqueda-grupo input::placeholder {
    color: #847969;
}

.busqueda-grupo input:focus {
    border-color: #d6b56d;
    box-shadow: 0 0 0 3px #d6b56d20;
}

/* BOTÓN BUSCAR */
.boton-dorado {
    height: 43px;
    padding: 0 22px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #e2c27c, #b99149);
    color: #211a12;
    border: 1px solid #ead19b;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .4px;
    box-shadow: 0 3px 9px #0004;
    transition: all .25s ease;
    white-space: nowrap;
}

.boton-dorado::before {
    content: "⌕";
    font-size: 19px;
    line-height: 1;
}

.boton-dorado:hover {
    background: linear-gradient(135deg, #f0dba8, #d6b56d);
    box-shadow: 0 5px 15px #d6b56d35;
    transform: translateY(-2px);
}

/* BOTÓN LIMPIAR */
.boton-limpiar {
    height: 43px;
    padding: 0 17px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    background: #302920;
    color: #d6c8b0;
    border: 1px solid #62513a;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all .25s ease;
    white-space: nowrap;
}

.boton-limpiar::before {
    content: "↻";
    font-size: 16px;
}

.boton-limpiar:hover {
    background: #403526;
    border-color: #d6b56d;
    color: #f0dba8;
    transform: translateY(-2px);
}

/* BOTÓN REGISTRAR CLIENTE */
.boton-registrar {
    min-height: 49px;
    padding: 0 22px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 11px;
    background: linear-gradient(135deg, #d6b56d, #a98240);
    color: #211a12 !important;
    border: 1px solid #ead19b;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .4px;
    text-decoration: none;
    box-shadow: 0 4px 12px #0005;
    transition: all .25s ease;
    white-space: nowrap;
}

.boton-registrar span {
    width: 23px;
    height: 23px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    background: #211a12;
    color: #ead19b;
    border-radius: 50%;
    font-size: 18px;
    line-height: 1;
}

.boton-registrar:hover {
    background: linear-gradient(135deg, #f0dba8, #d6b56d);
    color: #211a12 !important;
    transform: translateY(-3px);
    box-shadow: 0 7px 18px #d6b56d30;
}

/* AJUSTE PARA CELULARES */
@media (max-width: 650px) {
    .clientes-herramientas {
        align-items: stretch;
    }

    .busqueda-grupo {
        flex-wrap: wrap;
    }

    .busqueda-grupo input {
        flex-basis: 100%;
    }

    .boton-dorado,
    .boton-limpiar {
        flex: 1;
    }

    .boton-registrar {
        width: 100%;
    }
}

/* ===== FORMULARIO DE CLIENTES ===== */

.formulario-panel {
    max-width: 850px;
    margin: 25px auto;
    padding: 30px;
    background: linear-gradient(145deg, #211d19, #191614);
    border: 1px solid #40382e;
    border-radius: 12px;
    box-shadow: 0 10px 30px #0003;
}

.formulario-encabezado {
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 1px solid #40382e;
}

.formulario-encabezado h2 {
    color: #ead19b;
    font-family: Georgia, serif;
    font-size: 25px;
    margin: 12px 0 8px;
}

.formulario-encabezado p {
    color: #bdb09d;
    font-size: 13px;
}

.formulario-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.campo-formulario {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.campo-completo {
    grid-column: 1 / -1;
}

.campo-formulario label {
    color: #ead19b;
    font-size: 12px;
    font-weight: 700;
}

.campo-formulario input,
.campo-formulario select {
    width: 100%;
    min-height: 43px;
    padding: 10px 13px;
    background: #11100f;
    color: #f2ede4;
    border: 1px solid #51432e;
    border-radius: 7px;
    font-size: 13px;
}

.campo-formulario input:focus,
.campo-formulario select:focus {
    outline: none;
    border-color: #d6b56d;
    box-shadow: 0 0 0 3px #d6b56d20;
}

.campo-formulario select option {
    background: #211d19;
    color: #f2ede4;
}

.error-campo {
    color: #e47c75;
    font-size: 11px;
}

.ayuda-campo {
    color: #a99b86;
    font-size: 11px;
}

.formulario-acciones {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid #40382e;
}

.boton-principal,
.boton-secundario {
    min-height: 43px;
    padding: 0 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .25s ease;
    cursor: pointer;
}

.boton-principal {
    background: linear-gradient(135deg, #d6b56d, #a98240);
    color: #211a12;
    border: 1px solid #ead19b;
}

.boton-principal:hover {
    background: #ead19b;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px #d6b56d30;
}

.boton-secundario {
    background: #302920;
    color: #d6c8b0;
    border: 1px solid #62513a;
}

.boton-secundario:hover {
    background: #403526;
    color: #ead19b;
    border-color: #d6b56d;
}

@media(max-width: 600px) {
    .formulario-panel {
        padding: 20px;
    }

    .formulario-grid {
        grid-template-columns: 1fr;
    }

    .campo-completo {
        grid-column: auto;
    }

    .formulario-acciones {
        flex-direction: column-reverse;
    }

    .boton-principal,
    .boton-secundario {
        width: 100%;
    }
}

/* ===== FICHA DEL CLIENTE ===== */

.ficha-panel {
    margin: 25px auto;
}

.ficha-encabezado {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.ficha-encabezado h2,
.pedidos-encabezado h3 {
    color: #ead19b;
    font-family: Georgia, serif;
    margin: 10px 0 7px;
}

.ficha-encabezado p {
    color: #bdb09d;
    font-size: 13px;
}

.ficha-acciones {
    display: flex;
    gap: 10px;
}

.ficha-datos,
.ficha-pedidos {
    background: linear-gradient(145deg, #211d19, #191614);
    border: 1px solid #40382e;
    border-radius: 11px;
    padding: 25px;
    margin-bottom: 25px;
}

.ficha-identidad {
    display: flex;
    align-items: center;
    gap: 17px;
    padding-bottom: 23px;
    border-bottom: 1px solid #40382e;
}

.avatar-cliente {
    width: 58px;
    height: 58px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: linear-gradient(135deg, #d6b56d, #94703a);
    color: #211a12;
    font-family: Georgia, serif;
    font-size: 20px;
    font-weight: bold;
    border: 2px solid #ead19b;
}

.ficha-identidad h3 {
    color: #f2ede4;
    font-family: Georgia, serif;
    font-size: 20px;
    margin-bottom: 6px;
}

.ficha-identidad span {
    color: #bdb09d;
    font-size: 12px;
}

.datos-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
    padding-top: 25px;
}

.dato-item {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.dato-item span {
    color: #b69a65;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.dato-item strong {
    color: #f2ede4;
    font-size: 13px;
    font-weight: 500;
    overflow-wrap: anywhere;
}

.pedidos-encabezado {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.pedidos-encabezado h3 {
    font-size: 21px;
}

.contador-pedidos {
    color: #ead19b;
    background: #302920;
    border: 1px solid #62513a;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 11px;
}

@media(max-width: 600px) {
    .datos-grid {
        grid-template-columns: 1fr;
    }

    .ficha-datos,
    .ficha-pedidos {
        padding: 18px;
    }

    .ficha-acciones {
        width: 100%;
    }

    .ficha-acciones a {
        flex: 1;
    }
}

/* ===== ACCIONES DE CLIENTES ===== */

.acciones-cliente {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.acciones-cliente form {
    margin: 0;
}

.boton-eliminar {
    padding: 8px 13px;
    background: linear-gradient(135deg, #482522, #321c1a);
    color: #ef938b;
    border: 1px solid #75413b;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: all .25s ease;
}

.boton-eliminar:hover {
    background: #71342f;
    color: #fff0ed;
    border-color: #e47c75;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px #e47c7520;
}

.eliminacion-bloqueada {
    display: inline-block;
    color: #bdb09d;
    font-size: 11px;
    padding: 7px 10px;
    background: #29241f;
    border: 1px solid #51432e;
    border-radius: 6px;
}

/* =========================================
   NAVEGACIÓN PRINCIPAL
========================================= */

nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    padding: 16px 28px;
}

.nav-enlaces {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.nav-enlaces a {
    color: #fff8e9;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    padding: 10px 15px;
    border-radius: 6px;
    transition: all .25s ease;
}

.nav-enlaces a:hover {
    background: rgba(201, 164, 92, .18);
    color: #e3bd76;
}

/* =========================================
   USUARIO AUTENTICADO
========================================= */

.nav-usuario {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
    margin-left: auto;
}

.usuario-info {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    text-align: right;
    gap: 5px;
}

.usuario-saludo {
    color: #fff8e9;
    font-family: Georgia, serif;
    font-size: 25px;
    font-weight: bold;
    line-height: 1.3;
}

.usuario-rol {
    color: #e3bd76;
    font-size: 10px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1.8px;
}

/* =========================================
   BOTONES DE SESIÓN
========================================= */

.btn-logout,
.btn-login {
    display: inline-block;
    border: 1px solid #c9a45c;
    background: #c9a45c;
    color: #35151e;
    padding: 10px 18px;
    border-radius: 7px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    transition: all .25s ease;
}

.btn-logout:hover,
.btn-login:hover {
    background: #f0d69e;
    border-color: #f0d69e;
    color: #35151e;
    transform: translateY(-2px);
}

nav form {
    margin: 0;
}

/* =========================================
   RESPONSIVE PARA CELULARES
========================================= */

@media (max-width: 650px) {
    nav {
        align-items: flex-start;
        padding: 15px;
    }

    .nav-enlaces {
        width: 100%;
    }

    .nav-usuario {
        width: 100%;
        align-items: flex-end;
    }

    .usuario-saludo {
        font-size: 21px;
    }
}


/* =========================================
   BOTÓN PRINCIPAL - VER CATÁLOGO
   LETRAS & MÁS
========================================= */

.hero-botones {
    display: flex;
    align-items: center;
    margin-top: 32px;
}

.btn-catalogo {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 22px;

    padding: 16px 27px;
    min-width: 205px;

    background: linear-gradient(135deg, #682d3b, #421b27);
    color: #fffaf2;

    border: 1px solid #c6a16b;
    border-radius: 6px;

    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    text-decoration: none;

    box-shadow: 0 8px 22px rgba(66, 27, 39, 0.20);

    transition: all 0.35s ease;
    overflow: hidden;
}

.btn-catalogo span {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 27px;
    height: 27px;

    border: 1px solid rgba(198, 161, 107, 0.65);
    border-radius: 50%;

    color: #e4c28d;
    font-size: 17px;

    transition: all 0.35s ease;
}

.btn-catalogo:hover {
    background: linear-gradient(135deg, #8a4050, #572631);
    color: #ffffff;

    transform: translateY(-4px);

    box-shadow: 0 13px 28px rgba(66, 27, 39, 0.30);
    border-color: #e2c18e;
}

.btn-catalogo:hover span {
    background: #c6a16b;
    color: #421b27;
    transform: translateX(4px);
}

.btn-catalogo:active {
    transform: translateY(-1px);
}

.btn-catalogo:focus-visible {
    outline: 3px solid #c6a16b;
    outline-offset: 4px;
}

/* Adaptación para celulares */
@media (max-width: 600px) {
    .hero-botones {
        justify-content: center;
    }

    .btn-catalogo {
        width: 100%;
        max-width: 260px;
    }
}

/* ==========================================
   LETRAS & MÁS - CATÁLOGO PREMIUM
   Diseño editorial elegante
========================================== */

.catalogo {
    --cat-vino: #542631;
    --cat-vino-oscuro: #351a22;
    --cat-dorado: #bd9862;
    --cat-crema: #faf6ef;
    --cat-texto: #44332e;

    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 48px 5% 85px;
    color: var(--cat-texto);

    background:
        radial-gradient(ellipse at 5% 10%, rgba(189,152,98,.12), transparent 30%),
        radial-gradient(ellipse at 95% 35%, rgba(84,38,49,.08), transparent 28%),
        linear-gradient(145deg, #fffdf9 0%, #f7f0e6 48%, #f2e9dc 100%);
}

/* Decoración ambiental del fondo */
.catalogo::before {
    content: "";
    position: absolute;
    z-index: -1;
    top: 160px;
    right: -150px;
    width: 420px;
    height: 420px;
    border: 1px solid rgba(189,152,98,.22);
    border-radius: 50%;
    box-shadow:
        0 0 0 25px rgba(189,152,98,.035),
        0 0 0 55px rgba(189,152,98,.025);
}

.catalogo::after {
    content: "L&M";
    position: absolute;
    z-index: -1;
    bottom: 30px;
    left: -25px;
    font-family: Georgia, serif;
    font-size: clamp(130px, 22vw, 290px);
    font-weight: bold;
    color: rgba(84,38,49,.035);
    pointer-events: none;
}

/* CABECERA DEL CATÁLOGO */
.catalogo-encabezado {
    position: relative;
    max-width: 1200px;
    margin: 0 auto 65px;
    padding: 65px 55px;
    overflow: hidden;
    border-radius: 5px;

    background:
        radial-gradient(circle at 85% 20%, rgba(255,255,255,.10), transparent 28%),
        linear-gradient(120deg, #351a22, #542631 65%, #71404a);

    border: 1px solid rgba(189,152,98,.65);
    box-shadow: 0 22px 50px rgba(53,26,34,.17);
    color: #fffaf2;
}

.catalogo-encabezado::before {
    content: "✦";
    position: absolute;
    right: 11%;
    top: 12%;
    font-size: 180px;
    color: rgba(214,183,133,.12);
    transform: rotate(15deg);
}

.catalogo-encabezado::after {
    content: "";
    position: absolute;
    right: 8%;
    bottom: -95px;
    width: 260px;
    height: 260px;
    border: 1px solid rgba(214,183,133,.35);
    border-radius: 50%;
    box-shadow: 0 0 0 18px rgba(214,183,133,.05);
}

.catalogo-encabezado h1 {
    position: relative;
    z-index: 1;
    max-width: 700px;
    margin: 15px 0;
    color: #fffaf2;
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(38px, 5vw, 62px);
    font-weight: 500;
    line-height: 1.12;
    letter-spacing: -1.5px;
}

.catalogo-encabezado p {
    position: relative;
    z-index: 1;
    max-width: 600px;
    color: rgba(255,250,242,.82);
    font-size: 15px;
    line-height: 1.9;
}

.catalogo-encabezado > span,
.catalogo-encabezado .subtitulo-dorado {
    position: relative;
    z-index: 1;
    color: #dfbd88;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

/* SECCIÓN DE PRODUCTOS */
.catalogo > h2,
.catalogo .catalogo-titulo h2 {
    color: var(--cat-vino);
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(28px, 3vw, 39px);
    font-weight: 500;
}

.catalogo-grid {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 28px;
    max-width: 1250px;
    margin: 35px auto 0;
}

/* TARJETAS */
.producto-card {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;

    background: rgba(255,253,249,.94);
    border: 1px solid #e8ddce;
    border-radius: 7px;

    box-shadow: 0 8px 24px rgba(64,42,35,.07);
    transition: transform .35s ease, box-shadow .35s ease,
                border-color .35s ease;
}

.producto-card:hover {
    transform: translateY(-8px);
    border-color: var(--cat-dorado);
    box-shadow: 0 20px 40px rgba(64,42,35,.14);
}

/* ÁREA DE IMAGEN */
.producto-imagen {
    position: relative;
    height: 245px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;

    background:
        radial-gradient(circle at center, #fffdf8 0%, #f2e9dc 100%);
    border-bottom: 1px solid #e9dfd2;
}

.producto-imagen img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 18px;
    transition: transform .5s ease;
}

.producto-card:hover .producto-imagen img {
    transform: scale(1.07);
}

.producto-sin-imagen {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;

    color: #92785d;
    font-family: Georgia, serif;
    font-size: 13px;
    letter-spacing: 2px;
    text-align: center;

    background:
        radial-gradient(circle at center, rgba(255,255,255,.9), transparent 65%),
        repeating-linear-gradient(
            45deg,
            #f7f0e6,
            #f7f0e6 12px,
            #f2e9dc 12px,
            #f2e9dc 24px
        );
}

.producto-sin-imagen::before {
    content: "✧";
    color: var(--cat-dorado);
    font-size: 38px;
}

/* INFORMACIÓN */
.producto-card h3 {
    margin: 8px 20px;
    color: var(--cat-vino);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 22px;
    font-weight: 600;
}

.producto-card p {
    margin: 5px 20px 16px;
    color: #766b61;
    font-size: 13px;
    line-height: 1.7;
}

.producto-card .producto-categoria {
    margin: 20px 20px 0;
    color: #a17b4e;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.7px;
    text-transform: uppercase;
}

/* PRECIO Y DISPONIBILIDAD */
.producto-card .producto-precio {
    margin: auto 20px 8px;
    padding-top: 15px;
    color: var(--cat-vino);
    font-family: Georgia, serif;
    font-size: 25px;
    font-weight: bold;
}

.producto-card .producto-disponibilidad {
    margin: 0 20px 20px;
    color: #477451;
    font-size: 12px;
    font-weight: 700;
}

/* ADAPTACIÓN A PANTALLAS */
@media (max-width: 900px) {
    .catalogo-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .catalogo-encabezado {
        padding: 50px 35px;
    }
}

@media (max-width: 600px) {
    .catalogo {
        padding: 25px 15px 55px;
    }

    .catalogo-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .catalogo-encabezado {
        padding: 40px 24px;
        margin-bottom: 40px;
    }

    .producto-imagen {
        height: 230px;
    }
}


/* =====================================================
   LETRAS & MÁS | CATÁLOGO PREMIUM
   Identidad: Vino, oro y marfil
===================================================== */

.catalogo {
    --vino: #501b29;
    --vino-profundo: #300e19;
    --vino-claro: #783b49;
    --oro: #c6a16b;
    --oro-claro: #e8c995;
    --marfil: #fffaf1;
    --crema: #f5eadb;
    --texto: #44312d;

    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 35px 4% 75px;
    color: var(--texto);

    background:
        radial-gradient(ellipse at 10% 15%, rgba(198,161,107,.18), transparent 30%),
        radial-gradient(ellipse at 90% 50%, rgba(120,59,73,.09), transparent 32%),
        linear-gradient(145deg, #fffaf2, #f5e9d8 55%, #f9f0e4);
}

.catalogo::before {
    content: "✦";
    position: absolute;
    z-index: -1;
    top: 400px;
    right: 3%;
    color: rgba(198,161,107,.13);
    font-size: 180px;
    pointer-events: none;
}

.catalogo::after {
    content: "L&M";
    position: absolute;
    z-index: -1;
    bottom: 30px;
    left: -25px;
    color: rgba(80,27,41,.035);
    font-family: Georgia, serif;
    font-size: 240px;
    font-weight: bold;
    pointer-events: none;
}

/* CABECERA PRINCIPAL */

.catalogo-encabezado {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    max-width: 1450px;
    min-height: 300px;
    margin: 0 auto 48px;
    padding: 65px 7%;

    display: flex;
    flex-direction: column;
    justify-content: center;

    color: var(--marfil);
    border: 1px solid var(--oro);
    border-radius: 5px;

    background:
        radial-gradient(circle at 85% 25%, rgba(198,161,107,.19), transparent 28%),
        radial-gradient(circle at 75% 90%, rgba(255,255,255,.07), transparent 30%),
        linear-gradient(115deg, #2d0d17, #501b29 58%, #713745);

    box-shadow: 0 22px 50px rgba(48,14,25,.22);
}

.catalogo-encabezado::before {
    content: "❧";
    position: absolute;
    z-index: -1;
    right: 5%;
    bottom: -95px;
    color: rgba(232,201,149,.22);
    font-family: Georgia, serif;
    font-size: 330px;
    transform: rotate(-20deg);
}

.catalogo-encabezado::after {
    content: "✧";
    position: absolute;
    right: 15%;
    top: 15%;
    color: var(--oro-claro);
    font-size: 65px;
    opacity: .65;
}

.catalogo-encabezado > span,
.catalogo-encabezado .subtitulo-dorado {
    position: relative;
    z-index: 1;
    color: var(--oro-claro);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.catalogo-encabezado h1 {
    position: relative;
    z-index: 1;
    max-width: 750px;
    margin: 18px 0;
    color: var(--marfil);
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(38px, 5vw, 65px);
    font-weight: 500;
    line-height: 1.08;
    letter-spacing: -1.5px;
}

.catalogo-encabezado p {
    position: relative;
    z-index: 1;
    max-width: 590px;
    margin: 0;
    color: rgba(255,250,241,.85);
    font-family: Georgia, serif;
    font-size: 16px;
    line-height: 1.8;
}

/* TITULO Y CONTADOR */

.catalogo > h2,
.catalogo-titulo h2 {
    margin: 0;
    color: var(--vino);
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(27px, 3vw, 39px);
    font-weight: 600;
    text-align: center;
}

.catalogo-contador {
    display: block;
    margin: 8px 0 25px;
    color: #98764e;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    text-align: center;
}

/* CUADRÍCULA DE PRODUCTOS */

.catalogo-grid {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 20px;
    max-width: 1500px;
    margin: 30px auto 0;
}

/* TARJETAS */

.producto-card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;

    background: rgba(255,252,246,.96);
    border: 1px solid #e6d3b9;
    border-radius: 12px;

    box-shadow: 0 5px 18px rgba(65,37,29,.08);

    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease;
}

.producto-card:hover {
    transform: translateY(-7px);
    border-color: var(--oro);
    box-shadow: 0 17px 32px rgba(65,37,29,.16);
}

/* IMAGEN DEL PRODUCTO */

.producto-imagen {
    position: relative;
    height: 205px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;

    background:
        radial-gradient(circle at 50% 45%, #fffdf9, #f4e8d9);
    border-bottom: 1px solid #ebdfd0;
}

.producto-imagen img {
    display: block;
    width: 100%;
    height: 100%;
    padding: 13px;
    object-fit: contain;
    transition: transform .45s ease;
}

.producto-card:hover .producto-imagen img {
    transform: scale(1.08);
}

/* CUANDO TODAVÍA NO HAY FOTOGRAFÍA */

.producto-sin-imagen {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;

    color: #98764e;
    font-family: Georgia, serif;
    font-size: 12px;
    letter-spacing: 2px;
    text-align: center;

    background:
        radial-gradient(circle, #fffdf9, transparent 70%),
        linear-gradient(135deg, #f5eadb, #eee0cf);
}

.producto-sin-imagen::before {
    content: "✧";
    color: var(--oro);
    font-size: 43px;
}

/* CATEGORÍA DEL PRODUCTO */

.producto-categoria {
    display: inline-block;
    align-self: flex-start;
    margin: 15px 15px 4px;
    padding: 6px 11px;

    color: var(--marfil);
    background: var(--vino);

    border-radius: 30px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* NOMBRE Y DESCRIPCIÓN */

.producto-card h3 {
    margin: 8px 15px 5px;
    color: var(--vino);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 19px;
    font-weight: 700;
    line-height: 1.3;
}

.producto-card p {
    margin: 4px 15px 13px;
    color: #77675d;
    font-size: 12px;
    line-height: 1.65;
}

/* PRECIO */

.producto-precio {
    margin: auto 15px 7px;
    padding-top: 12px;
    color: var(--vino);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 23px;
    font-weight: 800;
}

/* DISPONIBILIDAD */

.producto-disponibilidad {
    margin: 0 15px 16px;
    color: #47764d;
    font-size: 11px;
    font-weight: 800;
}

.producto-disponibilidad.agotado {
    color: #a23d3d;
}

/* MENSAJE CUANDO NO HAY PRODUCTOS */

.catalogo-vacio {
    max-width: 650px;
    margin: 45px auto;
    padding: 45px 25px;
    text-align: center;
    color: #78675d;
    background: rgba(255,252,246,.9);
    border: 1px solid #e6d3b9;
    border-radius: 12px;
}

/* RESPONSIVE */

@media (max-width: 1200px) {
    .catalogo-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

@media (max-width: 950px) {
    .catalogo-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .catalogo-encabezado {
        padding: 50px 6%;
    }
}

@media (max-width: 680px) {
    .catalogo {
        padding: 22px 14px 50px;
    }

    .catalogo-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .catalogo-encabezado {
        min-height: 260px;
        padding: 38px 23px;
        margin-bottom: 35px;
    }

    .producto-imagen {
        height: 155px;
    }

    .producto-card h3 {
        font-size: 16px;
        margin-left: 11px;
        margin-right: 11px;
    }

    .producto-card p {
        margin-left: 11px;
        margin-right: 11px;
        font-size: 11px;
    }

    .producto-precio {
        margin-left: 11px;
        font-size: 20px;
    }

    .producto-disponibilidad {
        margin-left: 11px;
    }
}

@media (max-width: 380px) {
    .catalogo-grid {
        grid-template-columns: 1fr;
    }

    .producto-imagen {
        height: 220px;
    }
}

/* =========================================
   ILUSTRACIONES DECORATIVAS DEL CATÁLOGO
========================================= */

.producto-art {
    width: 100%;
    height: 100%;
    min-height: 205px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
    background:
        radial-gradient(circle at 50% 40%, #fffaf0 0%, #f1e4cf 75%);
}

.producto-art::before,
.producto-art::after {
    content: "";
    position: absolute;
    border: 1px solid rgba(159, 111, 45, .35);
    border-radius: 50%;
}

.producto-art::before {
    width: 175px;
    height: 175px;
}

.producto-art::after {
    width: 145px;
    height: 145px;
}

.producto-art-marco {
    position: relative;
    z-index: 1;
    width: 125px;
    height: 145px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 2px solid #bd9857;
    border-radius: 65px 65px 12px 12px;
    background: linear-gradient(145deg, #fffdf7, #f4e8d3);
    box-shadow: 0 10px 25px rgba(77, 42, 27, .15);
}

.producto-art-icono {
    font-size: 55px;
    line-height: 1;
    filter: drop-shadow(0 5px 3px rgba(65, 40, 20, .15));
}

.producto-art-icono::before {
    content: "✦";
}

.producto-art-marca {
    color: #702c37;
    font-family: Georgia, serif;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.producto-art-lema {
    color: #9b7945;
    font-size: 7px;
    letter-spacing: 1px;
}

/* Útiles escolares */

.producto-art--colores-x12 .producto-art-icono::before {
    content: "🖍️";
}

.producto-art--cuaderno-universitario .producto-art-icono::before {
    content: "📓";
}

.producto-art--lapiceros-azules .producto-art-icono::before {
    content: "🖊️";
}

.producto-art--mochila-escolar .producto-art-icono::before {
    content: "🎒";
}

.producto-art--regla-de-30-cm .producto-art-icono::before {
    content: "📏";
}

/* Peluches */

.producto-art--peluche-de-conejo .producto-art-icono::before {
    content: "🐰";
}

.producto-art--peluche-de-gato .producto-art-icono::before {
    content: "🐱";
}

.producto-art--peluche-de-oso .producto-art-icono::before {
    content: "🧸";
}

.producto-art--peluche-de-panda .producto-art-icono::before {
    content: "🐼";
}

.producto-art--peluche-de-unicornio .producto-art-icono::before {
    content: "🦄";
}

/* Sandalias */

.producto-art--sandalias-casuales .producto-art-icono::before {
    content: "👡";
}

.producto-art--sandalias-de-hombre .producto-art-icono::before {
    content: "👞";
}

.producto-art--sandalias-de-nina .producto-art-icono::before {
    content: "🩰";
}

.producto-art--sandalias-infantiles .producto-art-icono::before {
    content: "👟";
}

.producto-art--sandalias-playeras .producto-art-icono::before {
    content: "🩴";
}

/* Variaciones de color */

.producto-art--colores-x12,
.producto-art--lapiceros-azules,
.producto-art--sandalias-de-hombre {
    background: linear-gradient(135deg, #e8edf0, #d5dfe5);
}

.producto-art--peluche-de-conejo,
.producto-art--peluche-de-gato,
.producto-art--peluche-de-unicornio {
    background: linear-gradient(135deg, #f9e9e9, #f1d9df);
}

.producto-art--mochila-escolar,
.producto-art--peluche-de-oso,
.producto-art--peluche-de-panda {
    background: linear-gradient(135deg, #eee8dc, #dfd1b9);
}

.producto-art--sandalias-casuales,
.producto-art--sandalias-infantiles,
.producto-art--sandalias-playeras {
    background: linear-gradient(135deg, #e6eee6, #d2e2d5);
}


    </style>



</head>

<body>

    <header>
        <h1>LETRAS &amp; MÁS</h1>
        <p>Librería, útiles escolares y mucho más</p>
    </header>

    <nav>
        <div class="nav-enlaces">
            <a href="{{ route('inicio') }}">Inicio</a>

            @auth
                @if (in_array(auth()->user()->rol, ['administrador', 'empleado']))
                    <a href="{{ route('clientes.index') }}">Clientes</a>
                @endif

                @if (auth()->user()->rol === 'administrador')
                    <a href="{{ route('empleados.index') }}">Empleados</a>
                    <a href="{{ route('usuarios.index') }}">Usuarios</a>
                @endif
            @endauth
        </div>

        <div class="nav-usuario">
            @guest
                <a href="{{ route('login') }}" class="btn-login">
                    Iniciar sesión
                </a>
            @else
                @php
                    $usuario = auth()->user();

                    if ($usuario->rol === 'administrador') {
                        $nombre = 'Admin';
                    } elseif ($usuario->rol === 'empleado' && $usuario->empleado) {
                        $nombre = $usuario->empleado->nombres;
                    } elseif ($usuario->rol === 'cliente' && $usuario->cliente) {
                        $nombre = $usuario->cliente->nombres;
                    } else {
                        $nombre = $usuario->name;
                    }
                @endphp

                <div class="usuario-info">
                    <span class="usuario-saludo">
                        ¡Hola, {{ $nombre }}!
                    </span>

                    <span class="usuario-rol">
                        {{ strtoupper($usuario->rol) }}
                    </span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        Cerrar sesión
                    </button>
                </form>
            @endguest
        </div>
    </nav>

    <main>

        @if (session('ok'))
            <div class="aviso-ok">
                {{ session('ok') }}
            </div>
        @endif

        @if (session('error'))
            <div class="aviso-error">
                {{ session('error') }}
            </div>
        @endif

        @if (session('exito'))
            <div class="aviso-ok">
                {{ session('exito') }}
            </div>
        @endif

        @if ($errors->any() && !request()->routeIs('login'))
            <div class="aviso-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('contenido')

    </main>

    <footer>
        <p>&copy; {{ date('Y') }} LETRAS &amp; MÁS. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
