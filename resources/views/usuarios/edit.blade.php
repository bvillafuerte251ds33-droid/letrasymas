
@extends('layouts.app')

@section('contenido')

<style>
    .uf-page {
        max-width: 920px;
        margin: 40px auto;
        padding: 0 20px 45px;
    }

    .uf-card {
        overflow: hidden;
        background: #fffaf2;
        border: 1px solid #dfceb0;
        border-radius: 15px;
        box-shadow: 0 12px 32px rgba(53, 21, 30, .10);
    }

    .uf-header {
        padding: 29px 34px;
        background: linear-gradient(120deg, #35151e, #713447);
        border-bottom: 2px solid #c9a45c;
    }

    .uf-header h2 {
        margin: 0;
        color: #f4d99f;
        font-family: Georgia, serif;
        font-size: 29px;
        font-weight: 600;
    }

    .uf-header p {
        margin: 9px 0 0;
        color: #ead9c8;
        font-size: 13px;
    }

    .uf-body {
        padding: 32px 35px;
    }

    .uf-section-title {
        margin: 0 0 23px;
        padding-bottom: 13px;
        color: #54232d;
        border-bottom: 1px solid #e7dac7;
        font-family: Georgia, serif;
        font-size: 19px;
    }

    .uf-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .uf-field {
        margin-bottom: 21px;
    }

    .uf-field-full {
        grid-column: 1 / -1;
    }

    .uf-field label {
        display: block;
        margin-bottom: 8px;
        color: #59313b;
        font-size: 13px;
        font-weight: 700;
    }

    .uf-required {
        color: #a13b43;
    }

    .uf-control {
        display: block;
        width: 100%;
        min-height: 46px;
        box-sizing: border-box;
        padding: 12px 14px;
        color: #42232a;
        background: #fff;
        border: 1px solid #d9c9b0;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .uf-control:focus {
        outline: none;
        border-color: #b58b48;
        box-shadow: 0 0 0 3px rgba(181, 139, 72, .15);
    }

    .uf-control::placeholder {
        color: #aa9b8d;
    }

    .uf-control:disabled {
        color: #796b5c;
        background: #eee7dc;
        cursor: not-allowed;
    }

    .uf-help {
        margin: 7px 0 0;
        color: #8c7b6c;
        font-size: 11px;
        line-height: 1.5;
    }

    .uf-error {
        margin-top: 7px;
        color: #a52f37;
        font-size: 12px;
        font-weight: 600;
    }

    .uf-info {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        margin-top: 4px;
        padding: 15px;
        color: #705326;
        background: #f5ecd9;
        border: 1px solid #e6d4ad;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.6;
    }

    .uf-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 28px;
        padding-top: 23px;
        border-top: 1px solid #e7dac7;
    }

    .uf-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 145px;
        min-height: 44px;
        padding: 11px 20px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .uf-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 13px rgba(53, 21, 30, .13);
    }

    .uf-btn-save {
        color: #35151e;
        background: #d5b16c;
        border-color: #c9a45c;
    }

    .uf-btn-save:hover {
        color: #35151e;
        background: #f0d69e;
    }

    .uf-btn-cancel {
        color: #54232d;
        background: #f3ecdf;
        border-color: #d8c8b0;
    }

    .uf-btn-cancel:hover {
        color: #35151e;
        background: #e8d8bd;
    }

    @media(max-width: 620px) {
        .uf-page {
            padding: 0 12px 30px;
        }

        .uf-header {
            padding: 23px;
        }

        .uf-header h2 {
            font-size: 24px;
        }

        .uf-body {
            padding: 23px 19px;
        }

        .uf-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .uf-field-full {
            grid-column: auto;
        }

        .uf-actions {
            flex-direction: column-reverse;
        }

        .uf-btn {
            width: 100%;
        }
    }
</style>

<div class="uf-page">

    <section class="uf-card">

        <header class="uf-header">
            <h2>Editar usuario</h2>
            <p>Actualiza los datos y permisos de la cuenta seleccionada.</p>
        </header>

        <div class="uf-body">

            <h3 class="uf-section-title">Información de la cuenta</h3>

            <form action="{{ route('usuarios.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="uf-grid">

                    <div class="uf-field uf-field-full">
                        <label for="name">Nombre completo <span class="uf-required">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="uf-control"
                            value="{{ old('name', $user->name) }}"
                            maxlength="255"
                            required
                        >
                        @error('name')
                            <div class="uf-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="uf-field uf-field-full">
                        <label for="email">Correo electrónico <span class="uf-required">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="uf-control"
                            value="{{ old('email', $user->email) }}"
                            maxlength="255"
                            required
                        >
                        @error('email')
                            <div class="uf-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="uf-field">
                        <label for="password">Nueva contraseña</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="uf-control"
                            placeholder="Dejar vacío para conservarla"
                            minlength="8"
                            autocomplete="new-password"
                        >
                        <p class="uf-help">No es obligatorio cambiar la contraseña.</p>
                        @error('password')
                            <div class="uf-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="uf-field">
                        <label for="password_confirmation">Confirmar nueva contraseña</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="uf-control"
                            placeholder="Repite la nueva contraseña"
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>

                    <div class="uf-field uf-field-full">
                        <label for="rol">Rol de la cuenta <span class="uf-required">*</span></label>

                        @if (auth()->id() === $user->id)
                            <input
                                type="text"
                                class="uf-control"
                                value="Administrador — cuenta actual"
                                disabled
                            >
                            <input type="hidden" name="rol" value="{{ $user->rol }}">

                            <p class="uf-help">
                                Por seguridad, no puedes cambiar tu propio rol.
                            </p>
                        @else
                            <select name="rol" id="rol" class="uf-control" required>
                                <option value="administrador" {{ old('rol', $user->rol) === 'administrador' ? 'selected' : '' }}>Administrador</option>
                                <option value="empleado" {{ old('rol', $user->rol) === 'empleado' ? 'selected' : '' }}>Empleado</option>
                                <option value="cliente" {{ old('rol', $user->rol) === 'cliente' ? 'selected' : '' }}>Cliente</option>
                            </select>
                        @endif

                        @error('rol')
                            <div class="uf-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="uf-info">
                    <strong>Seguridad:</strong>
                    <span>Si dejas la nueva contraseña vacía, se conservará la contraseña actual de esta cuenta.</span>
                </div>

                <div class="uf-actions">
                    <a href="{{ route('usuarios.index') }}" class="uf-btn uf-btn-cancel">
                        Cancelar
                    </a>

                    <button type="submit" class="uf-btn uf-btn-save">
                        Guardar cambios
                    </button>
                </div>

            </form>

        </div>
    </section>

</div>

@endsection
