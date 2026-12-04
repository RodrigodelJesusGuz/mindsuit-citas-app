# MindSuit — Sistema de Gestión de Alumnos y Citas (Laravel 12)

Aplicación web desarrollada con **Laravel 12** para el registro y administración de alumnos y citas, con sistema de autenticación integrado, arquitectura MVC, migraciones de base de datos y vistas Blade compiladas con Vite.

## Características principales

- **Autenticación completa de usuarios** (registro, inicio de sesión, recuperación y restablecimiento de contraseña mediante `laravel/ui`).
- **Módulo de Alumnos (`AlumnoController`):** CRUD completo con vistas Blade dedicadas (`index`, `create`, `edit`, `show`).
- **Módulo de Citas (`CitaController`):** Programación y administración de citas vinculadas a alumnos.
- **Arquitectura MVC y Migraciones:** Esquema versionado con migraciones de Laravel y modelos Eloquent (`Alumno`, `Cita`, `User`).
- **Frontend moderno:** Integración de **Vite**, **Bootstrap 5 / TailwindCSS 4** y plantillas reutilizables Blade.

## Stack tecnológico

- **Backend:** PHP 8.2+, Laravel 12, Eloquent ORM
- **Frontend:** Blade, Vite 6, Bootstrap 5, TailwindCSS 4, Sass
- **Testing / Calidad:** Pest PHP, Laravel Pint

## Instalación local

```bash
# 1. Instalar dependencias PHP y JS
composer install
npm install

# 2. Configurar entorno
cp .env.example .env
php artisan key:generate

# 3. Configurar tu base de datos en .env y ejecutar migraciones
php artisan migrate

# 4. Compilar assets e iniciar servidor
npm run build
php artisan serve
```

## Autor

**Rodrigo del Jesus Guzman Reyes**  
Desarrollador de Software | Soporte TI  
[GitHub](https://github.com/RodrigodelJesusGuz)

## Licencia y derechos de uso

Este código se publica únicamente con fines de **portafolio profesional y evaluación técnica**. Consulta el archivo [LICENSE](LICENSE) para más detalles.
