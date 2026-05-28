<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Laravel Tabler.io Starter Kit

Laravel Tabler.io Starter Kit is a Laravel-based starter kit with a modern user interface powered by Tabler.io and Bootstrap 5.

This starter kit is designed to help developers build admin panels that reusable, scalable, and maintainable project structure without starting from scratch, creating repetitive templates, or spending time designing the initial database and application structure.

## Features

* Laravel 13
* Tabler.io Dashboard UI
* Bootstrap 5
* Authentication
* Role & Permission Management
* Dynamic Menu Management
* Dark / Light Mode
* Navbar & Sidebar Layout
* Reusable Blade Components
* Clean Architecture
* PostgreSQL (Default) & MySQL Support
* Docker Ready
* Activity Log Ready
* Responsive Design
* Vite Support

---

# Preview

The UI is built using Tabler.io, providing a modern, lightweight, and responsive dashboard experience.

Tabler is an open-source dashboard UI kit built on top of Bootstrap 5.

---

# Requirements

* PHP 8.3+
* Composer
* NodeJS & NPM
* MySQL / PostgreSQL
* Git

---

# Installation

## Clone Repository

```bash
git clone https://github.com/ibrohimthohari/laravel-tabler.io.git
```

Go to the project directory:

```bash
cd laravel-tabler.io
```

---

# Install Dependencies

```bash
composer install
```

---

# Install Frontend Dependencies

```bash
npm install
```

---

# Environment Setup

Copy the environment file:

```bash
cp .env.example .env
```

---

# Generate Application Key

```bash
php artisan key:generate
```

---

# Database Configuration

Configure your database connection in the `.env` file.

Example:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_tabler
DB_USERNAME=postgres
DB_PASSWORD=password
```

---

# Migration & Seeder

```bash
php artisan migrate --seed
```

---

# Build Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

---

# Run Application

```bash
php artisan serve
```

The application will run at:

```text
http://127.0.0.1:8000
```

---

# Default Login

```text
Username : admin
Password : Admin123!
```

---

# Folder Structure

```text
app/
├── Helpers
├── Http
├── Models
├── Services
├── Traits
├── Repositories
├── Observers
```

---

# Dynamic Menu

This starter kit supports database-driven dynamic menus.

Features:

* Parent Menu
* Sub Menu
* Role-based Access
* Tabler Icon Support
* Navbar & Sidebar Layout

---

# Activity Log

This starter kit includes a custom activity log system.

Features:

* Create Log
* Update Log
* Delete Log
* User Tracking
* Data Change History
* Multiple Model Support
* Optional Separate Database Connection

Simply add the following trait:

```php
use HasActivity;
```

to your Laravel model.

---

# Dark Mode

Supports:

* Light Mode
* Dark Mode
* System Mode

---

# Technology Stack

* Laravel
* Blade
* Bootstrap 5
* Tabler.io
* Vite
* PostgreSQL / MySQL

---

# Contributing

Pull requests and contributions are highly appreciated to improve this starter kit and make it more useful for the Laravel community.

---

# License

The Laravel Tabler.io Starter Kit is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

# Credits

* Laravel
* Tabler.io
* Bootstrap 5

Tabler is an open-source dashboard UI kit built on top of Bootstrap 5 with a modern and responsive design.
