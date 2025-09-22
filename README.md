<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Project: Library Transaction Processing System (TPS)

This project is a simple Library TPS demonstrating Laravel MVC with two related entities: `Sections` and `Students` (CRUD with Eloquent relationships).

### Tech Stack / Resources Used
- **Programming Language**: PHP (>= 8.2)
- **Framework**: Laravel 12.x (Laravel Framework 12.30.1)
- **Database (default for local)**: SQLite (file-based)
- **Alternative Databases (supported)**: MySQL/MariaDB, PostgreSQL, SQL Server (via Laravel database drivers)
- **ORM**: Eloquent (hasMany / belongsTo relationships)
- **View Layer**: Blade templates (`resources/views/sections`, `resources/views/students`, `resources/views/layouts`)
- **Routing**: Resource routes (`routes/web.php`)
- **Build Tool / Asset Bundler**: Vite (via `@vite` in Blade)
- **Node Tooling**: Node.js + npm (for assets; app runs without JS build if CSS/JS not needed)
- **Package Manager (PHP)**: Composer
- **HTTP Dev Server**: `php artisan serve`
- **Environment Management**: `.env` (Laravel config)
- **Logging**: Laravel log (storage/logs/)
- **Migrations**: Laravel schema migrations

### Key App Paths
- Models: `app/Models/Models/Section.php`, `app/Models/Models/Student.php`
- Controllers: `app/Http/Controllers/SectionController.php`, `app/Http/Controllers/StudentController.php`
- Routes: `routes/web.php`
- Migrations: `database/migrations/*create_sections_table.php`, `*create_students_table.php`
- Views: `resources/views/sections/*`, `resources/views/students/*`, `resources/views/layouts/app.blade.php`

