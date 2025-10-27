# Student and Section Management System

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Description / Overview

The Student and Section Management System is a web application built with Laravel MVC architecture that demonstrates the management of academic sections and student enrollment. This project showcases proper implementation of CRUD operations with Eloquent relationships between two related entities: `Sections` (academic departments/classes) and `Students`. The system provides a clean, intuitive interface for managing academic organizational structure and student enrollment records.

## Objectives

The main goals and learning outcomes of this project include:

- **MVC Architecture Mastery**: Demonstrate proper implementation of Laravel's Model-View-Controller pattern
- **Database Relationships**: Implement and utilize Eloquent ORM relationships (hasMany/belongsTo)
- **CRUD Operations**: Create, Read, Update, and Delete functionality for both entities
- **Laravel Framework Proficiency**: Utilize Laravel's built-in features including migrations, routing, and Blade templating
- **Web Development Best Practices**: Follow Laravel conventions and coding standards
- **Database Management**: Implement proper database schema design and migrations

## Features / Functionality

The system provides the following capabilities:

### Section Management
- **Create Sections**: Add new academic sections/departments with name and unique code
- **View Sections**: Display all sections in an organized list
- **Edit Sections**: Update section details and information
- **Delete Sections**: Remove sections from the system
- **Section-Student Relationship**: View students enrolled in each section

### Student Management
- **Create Students**: Add new students with first name, last name, email, and section assignment
- **View Students**: Display student records with associated section information
- **Edit Students**: Update student details and section assignments
- **Delete Students**: Remove student records from the system
- **Section Enrollment**: Assign students to appropriate academic sections

### System Features
- **Responsive Design**: Clean, modern interface that works across devices
- **Data Validation**: Form validation to ensure data integrity
- **Relationship Management**: Proper handling of section-student relationships
- **Navigation**: Intuitive navigation between different sections of the application

## Installation Instructions

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js and npm
- SQLite (default) or MySQL/PostgreSQL

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd finalMVC
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup**
   ```bash
   php artisan migrate
   ```

6. **Build Assets (Optional)**
   ```bash
   npm run build
   ```

7. **Start the Development Server**
   ```bash
   php artisan serve
   ```

The application will be available at `http://localhost:8000`

## Usage

### Accessing the Application
1. Navigate to `http://localhost:8000` in your web browser
2. Use the navigation menu to access different sections

### Managing Academic Sections
1. Click on "Sections" in the navigation
2. Use the "Create New Section" button to add new academic sections
3. Enter section name and unique code
4. Click on section names to view enrolled students
5. Use edit/delete buttons to modify or remove sections

### Managing Students
1. Click on "Students" in the navigation
2. Use the "Create New Student" button to add new students
3. Enter first name, last name, email, and select academic section
4. Use edit/delete buttons to modify or remove student records

### Key Features
- **Section-Student Relationship**: Students are automatically linked to their assigned sections
- **Data Validation**: Forms include validation to prevent invalid data entry
- **Responsive Interface**: The application works seamlessly on desktop and mobile devices

## Screenshots or Code Snippets

### Database Schema
```sql
-- Sections Table
CREATE TABLE sections (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Students Table
CREATE TABLE students (
    id BIGINT PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    section_id BIGINT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE
);
```

### Model Relationships
```php
// Section Model
class Section extends Model
{
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}

// Student Model
class Student extends Model
{
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
```

### Controller Example
```php
// SectionController
public function index()
{
    $sections = Section::with('students')->get();
    return view('sections.index', compact('sections'));
}
```

## Tech Stack / Resources Used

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

## Contributors

- **Isabelucas Ganasi** - Developer and Project Creator

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

