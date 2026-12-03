# LETRAS & MÁS

## Descripción del proyecto

LETRAS & MÁS es un proyecto web desarrollado con Laravel y MySQL. Su objetivo es servir como base para un sistema de gestión de una librería dedicada a la venta de útiles escolares, artículos de librería, peluches y sandalias.

## Tecnologías utilizadas

- **PHP:** 8.3.30
- **Laravel:** 13.45.0
- **Base de datos:** MySQL 8.4.3
- **Gestor de dependencias:** Composer
- **Control de versiones:** Git y GitHub
- **Entorno de desarrollo:** Laragon

## Requisitos previos

Antes de instalar el proyecto, se debe contar con:

- PHP 8.3 o superior.
- Composer.
- MySQL.
- Node.js y NPM.
- Git.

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

```bash
copy .env.example .env
```

### 6. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 7. Configurar la base de datos

Crear una base de datos MySQL llamada `letrasymas`.

Después, configurar las siguientes variables en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=letrasymas
DB_USERNAME=root
DB_PASSWORD=
```

Colocar la contraseña local de MySQL en `DB_PASSWORD` si corresponde.

### 8. Ejecutar las migraciones

```bash
php artisan migrate
```

### 9. Iniciar el servidor de desarrollo

```bash
php artisan serve
```

Abrir en el navegador:

http://127.0.0.1:8000

## Configuración regional

- **Idioma:** Español.
- **Zona horaria:** America/Lima.
- **Base de datos:** MySQL.

## Autor

**Brandon Villafuerte Pompilla**

Proyecto académico – Desarrollo de Sistemas de Información.

## Repositorio

[GitHub - LETRAS & MÁS](https://github.com/bvillafuerte251ds33-droid/letrasymas)