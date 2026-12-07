
@extends('layouts.app')

@section('contenido')

<style>
    .um-page {
        max-width: 1250px;
        margin: 38px auto;
        padding: 0 22px 45px;
        color: #42232a;
    }

    .um-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        padding: 28px 32px;
        margin-bottom: 25px;
        background: linear-gradient(120deg, #35151e, #713447);
        border: 1px solid #c9a45c;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(53, 21, 30, .14);
    }

    .um-hero h2 {
        margin: 0;
        color: #f4d99f;
        font-family: Georgia, serif;
        font-size: 31px;
        font-weight: 600;
    }

    .um-hero p {
        margin: 9px 0 0;
        color: #ead9c8;
        font-size: 14px;
    }

    .um-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s ease, color .2s ease,
                    border-color .2s ease, transform .2s ease,
                    box-shadow .2s ease;
        box-sizing: border-box;
    }

    .um-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0, 0, 0, .13);
    }

    .um-btn-primary {
        background: #d5b16c;
        color: #35151e;
        border-color: #e8ca8c;
    }

    .um-btn-primary:hover {
        background: #f0d69e;
        color: #35151e;
    }

    .um-btn-secondary {
        background: #f4ecdf;
        color: #54232d;
        border-color: #d8c6a9;
    }

    .um-btn-secondary:hover {
        background: #e8d8bd;
        color: #35151e;
    }

    .um-btn-edit {
        background: #ead6a9;
        color: #624719;
        border-color: #d5b16c;
    }

    .um-btn-edit:hover {
        background: #d5b16c;
        color: #35151e;
    }

    .um-btn-delete {
        background: #9d3540;
        color: #fff;
        border-color: #9d3540;
    }

    .um-btn-delete:hover {
        background: #7d2530;
        color: #fff;
    }

    .um-panel {
        margin-bottom: 23px;
        padding: 22px;
        background: #fffaf2;
        border: 1px solid #e4d5bd;
        border-radius: 13px;
        box-shadow: 0 5px 18px rgba(67, 39, 30, .06);
    }

    .um-panel-title {
        margin: 0 0 16px;
        color: #54232d;
        font-family: Georgia, serif;
        font-size: 19px;
    }

    .um-filters {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) 220px auto auto;
        align-items: end;
        gap: 13px;
    }

    .um-field label {
        display: block;
        margin-bottom: 8px;
        color: #5b3540;
        font-size: 13px;
        font-weight: 700;
    }

    .um-control {
        display: block;
        width: 100%;
        min-height: 43px;
        box-sizing: border-box;
        padding: 10px 12px;
        color: #42232a;
        background: #fff;
        border: 1px solid #d8c8b0;
        border-radius: 7px;
        font: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .um-control:focus {
        outline: none;
        border-color: #b58b48;
        box-shadow: 0 0 0 3px rgba(181, 139, 72, .15);
    }

    .um-table-card {
        overflow: hidden;
        background: #fffaf2;
        border: 1px solid #e4d5bd;
        border-radius: 13px;
        box-shadow: 0 7px 22px rgba(67, 39, 30, .07);
    }

    .um-table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 20px 23px;
        border-bottom: 1px solid #e9ddca;
    }

    .um-table-heading h3 {
        margin: 0;
        color: #54232d;
        font-family: Georgia, serif;
        font-size: 20px;
    }

    .um-count {
        padding: 7px 12px;
        color: #704c1b;
        background: #f1e4c9;
        border: 1px solid #e0c991;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .um-table-scroll {
        overflow-x: auto;
    }

    .um-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .um-table thead {
        background: #54232d;
    }

    .um-table th {
        padding: 15px 16px;
        color: #f3d99e;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .7px;
        white-space: nowrap;
    }

    .um-table td {
        padding: 15px 16px;
        color: #514047;
        border-bottom: 1px solid #eee5d8;
        font-size: 13px;
        vertical-align: middle;
    }

    .um-table tbody tr:nth-child(even) {
        background: #faf4e9;
    }

    .um-table tbody tr:hover {
        background: #f3e8d5;
    }

    .um-table tbody tr:last-child td {
        border-bottom: none;
    }

    .um-id {
        color: #9a7a4d;
        font-weight: 700;
    }

    .um-name {
        color: #54232d;
        font-weight: 700;
    }

    .um-email {
        color: #75636a;
    }

    .um-role {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .um-role-administrador {
        background: #f1e2c1;
        color: #79531b;
    }

    .um-role-empleado {
        background: #e1e8f5;
        color: #3c5688;
    }

    .um-role-cliente {
        background: #e0eee3;
        color: #356746;
    }

    .um-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .um-actions form {
        margin: 0;
    }

    .um-self {
        display: inline-block;
        padding: 7px 10px;
        color: #79531b;
        background: #f5ead3;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .um-empty {
        padding: 45px 20px !important;
        color: #8b776b !important;
        text-align: center;
        font-size: 14px !important;
    }

    .um-pagination {
        padding: 20px;
        background: #fffaf2;
        border-top: 1px solid #e9ddca;
    }

    .um-pagination nav {
        background: transparent;
        box-shadow: none;
    }

    .um-pagination nav > div {
        box-shadow: none;
    }

    @media(max-width: 800px) {
        .um-filters {
            grid-template-columns: 1fr 1fr;
        }

        .um-hero h2 {
            font-size: 26px;
        }
    }

    @media(max-width: 520px) {
        .um-page {
            padding: 0 12px 30px;
        }

        .um-hero {
            padding: 23px 19px;
        }

        .um-filters {
            grid-template-columns: 1fr;
        }

        .um-panel {
            padding: 16px;
        }

        .um-btn {
            width: 100%;
        }

        .um-actions .um-btn {
            width: auto;
        }
    }
</style>

<div class="um-page">

    <section class="um-hero">
        <div>
            <h2>Gestión de usuarios</h2>
            <p>Administración de cuentas, accesos y roles de LETRAS &amp; MÁS.</p>
        </div>

        <a href="{{ route('usuarios.create') }}" class="um-btn um-btn-primary">
            + Registrar usuario
        </a>
    </section>

    <section class="um-panel">
        <h3 class="um-panel-title">Buscar y filtrar usuarios</h3>

        <form action="{{ route('usuarios.index') }}" method="GET" class="um-filters">

            <div class="um-field">
                <label for="buscar">Nombre o correo electrónico</label>
                <input
                    type="text"
                    id="buscar"
                    name="buscar"
                    class="um-control"
                    placeholder="Escribe para buscar..."
                    value="{{ $buscar }}"
                >
            </div>

            <div class="um-field">
                <label for="rol">Filtrar por rol</label>
                <select name="rol" id="rol" class="um-control">
                    <option value="">Todos los roles</option>
                    <option value="administrador" {{ $rol === 'administrador' ? 'selected' : '' }}>Administrador</option>
                    <option value="empleado" {{ $rol === 'empleado' ? 'selected' : '' }}>Empleado</option>
                    <option value="cliente" {{ $rol === 'cliente' ? 'selected' : '' }}>Cliente</option>
                </select>
            </div>

            <button type="submit" class="um-btn um-btn-primary">
                Buscar
            </button>

            <a href="{{ route('usuarios.index') }}" class="um-btn um-btn-secondary">
                Limpiar
            </a>

        </form>
    </section>

    <section class="um-table-card">

        <div class="um-table-heading">
            <h3>Usuarios registrados</h3>
            <span class="um-count">{{ $usuarios->total() }} registros</span>
        </div>

        <div class="um-table-scroll">
            <table class="um-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre completo</th>
                        <th>Correo electrónico</th>
                        <th>Rol asignado</th>
                        <th>Fecha de registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td class="um-id">#{{ $usuario->id }}</td>

                            <td class="um-name">{{ $usuario->name }}</td>

                            <td class="um-email">{{ $usuario->email }}</td>

                            <td>
                                <span class="um-role um-role-{{ $usuario->rol }}">
                                    {{ $usuario->rol }}
                                </span>
                            </td>

                            <td>{{ $usuario->created_at?->format('d/m/Y') }}</td>

                            <td>
                                <div class="um-actions">

                                    <a
                                        href="{{ route('usuarios.edit', $usuario) }}"
                                        class="um-btn um-btn-edit"
                                    >
                                        Editar
                                    </a>

                                    @if (auth()->id() !== $usuario->id)
                                        <form
                                            action="{{ route('usuarios.destroy', $usuario) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="um-btn um-btn-delete">
                                                Eliminar
                                            </button>
                                        </form>
                                    @else
                                        <span class="um-self">Tu cuenta</span>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="um-empty">
                                No se encontraron usuarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="um-pagination">
            {{ $usuarios->links() }}
        </div>

    </section>

</div>

@endsection
