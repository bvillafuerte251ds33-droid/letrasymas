
# LETRAS & MÁS

## Descripción del proyecto

LETRAS & MÁS es un proyecto web desarrollado con Laravel y MySQL. Está orientado a la gestión de una tienda dedicada a la venta de útiles escolares, artículos de librería, peluches y sandalias.

## Tecnologías utilizadas

- **PHP:** 8.3.30
- **Laravel:** 13.45.0
- **Base de datos:** MySQL 8.4.3
- **Gestor de dependencias:** Composer
- **Frontend:** Node.js y NPM
- **Control de versiones:** Git y GitHub
- **Entorno de desarrollo:** Laragon

## Estructura de la base de datos

El sistema cuenta con las siguientes tablas:

- `users`: usuarios y roles del sistema.
- `clientes`: información de los clientes.
- `productos`: catálogo de productos.
- `pedidos`: pedidos realizados por los clientes.
- `detalle_pedidos`: productos incluidos en cada pedido.

## Roles del sistema

- **administrador:** administra el sistema.
- **empleado:** gestiona las operaciones de la tienda.
- **cliente:** representa a los compradores.

## Instalación del proyecto

### 1. Clonar el repositorio

```bash
git clone https://github.com/bvillafuerte251ds33-droid/letrasymas.git
```

### 2. Ingresar a la carpeta

```bash
cd letrasymas
```

### 3. Instalar dependencias de PHP

```bash
composer install
```

### 4. Instalar dependencias de JavaScript

```bash
npm install
```

### 5. Crear el archivo de entorno

En Windows:

```powershell
copy .env.example .env
```

### 6. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 7. Crear y configurar la base de datos

Crear una base de datos MySQL llamada `letrasymas`.

Configurar las siguientes variables en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=letrasymas
DB_USERNAME=root
DB_PASSWORD=
```

Colocar la contraseña local de MySQL en `DB_PASSWORD` si corresponde.

### 8. Ejecutar las migraciones y seeders

Para una base de datos nueva:

```bash
php artisan migrate --seed
```

Este comando crea las tablas y carga los datos de demostración.

### 9. Compilar los recursos frontend

```bash
npm run build
```

### 10. Iniciar el servidor

```bash
php artisan serve
```

Abrir en el navegador:

http://127.0.0.1:8000

## Datos de demostración

Los seeders generan los siguientes registros:

| Tabla | Registros |
|---|---:|
| Usuarios | 3 |
| Clientes | 40 |
| Productos | 15 |
| Pedidos | 80 |
| Detalles de pedidos | 158 |

### Cuentas de prueba

| Rol | Correo electrónico |
|---|---|
| Administrador | admin@letrasymas.test |
| Empleado | empleado@letrasymas.test |
| Cliente | cliente@letrasymas.test |

**Contraseña de demostración:** `password123`

Estas cuentas son únicamente para pruebas locales. Cambiar las contraseñas antes de utilizar el sistema en producción.

## Reglas de integridad de datos

- El DNI del cliente debe ser único y tener 8 dígitos.
- Los productos pertenecen a una de las categorías permitidas: útiles escolares, peluches o sandalias.
- El stock de los productos no puede ser negativo.
- Cada pedido debe estar relacionado con un cliente existente.
- Cada detalle pertenece a un pedido y a un producto existente.
- Un producto no puede repetirse dentro del mismo pedido.
- No se permite eliminar un cliente que tenga pedidos relacionados.
- No se permite eliminar un producto utilizado en detalles de pedidos.
- Los totales de los pedidos de demostración coinciden con la suma de sus detalles.

La validación de precios positivos y de cantidades de compra que no superen el stock también debe mantenerse en la lógica de la aplicación.

## Configuración regional

- **Idioma:** Español.
- **Zona horaria:** America/Lima.
- **Base de datos:** MySQL.

## Autor

**Brandon Villafuerte Pompilla**

Proyecto académico – Desarrollo de Sistemas de Información.

## Repositorio

[GitHub - LETRAS & MÁS](https://github.com/bvillafuerte251ds33-droid/letrasymas)
