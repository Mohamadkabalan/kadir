# Medical Practice Website

A multilingual website for a medical practice, built for a client in healthcare. Practice staff manage the content (banners, about text, team, services, blog posts) in an admin panel, and the public pages read that content from the database.

**Built on:**
- [Laravel](https://laravel.com) 8 application skeleton (MIT)
- [Voyager](https://voyager.devdojo.com) admin panel (`tcg/voyager`, MIT), mounted at `/admin`
- A third-party HTML/CSS site template ("Mediva", per the header of `public/css/style.css`) for the front-end design, plus the jQuery plugins bundled with it

The custom work is the Laravel integration: Blade layouts and partials built from the template, models, controllers, routes, localisation, and the contact and newsletter forms.

## Features

- Home page sections fed from the database: hero banner, about, team, latest blog posts
- Team page, services and blog listings with AJAX pagination, and service and blog detail pages
- Contact form and newsletter sign-up that store submissions through JSON endpoints
- Language switching via `/locale/{locale}`, stored in the session and applied by a `Localization` middleware. German and Arabic translation strings are included, and RTL styles are available
- Content managed through Voyager BREAD screens
- `sitemap.xml` and Google Search Console verification file for SEO

## Stack

PHP 7.3/8, Laravel 8, Voyager 1.5, MySQL, Blade, jQuery, Bootstrap. Docker files for Laravel Sail are included.

## Getting started

```bash
composer install
cp .env.example .env          # set DB credentials and APP_URL
php artisan key:generate
php artisan migrate           # app content tables + Voyager's tables
php artisan db:seed           # Voyager roles, permissions, menus and settings
php artisan storage:link      # serves uploaded images from public/storage
php artisan serve
```

The migrations in `database/migrations` create the content tables the public pages read (banners, abouts, teams, services, blogs, testimonials) and the tables the forms write to (contacts, newsletters). Their BREAD screens are then set up in Voyager.

Optional settings in `.env`: `APP_Languages` / `Fallback_Languages` (default locale, `de`) and `GOOGLE_TAG_MANAGER_ID` (tracking is only rendered when this is set).

## Tests

```bash
php artisan test              # or vendor/bin/phpunit
```

Tests run against an in-memory SQLite database (see `phpunit.xml`), so the PHP `pdo_sqlite` extension is required.

## Project structure

```
app/*.php                       Eloquent models for site content (Banner, About, Team, Service, Blog, ...)
app/Http/Controllers/           Team, Services, Blogs, Contact, NewsLetter
app/Http/Middleware/Localization.php
resources/views/                Blade views per page (home/, about/, team/, services/, blogs/, contact-us/)
resources/lang/{de,ar}/         translation strings
public/css, public/js           template assets
```
