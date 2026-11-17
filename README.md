# PHP MVC Framework

A small demo web application (home, contact form, registration, login, profile) built on a self-written PHP MVC core.

## Context

Learning project built in May 2023 to understand how an MVC framework works under the hood: routing, request/response handling, models with validation, views with layouts, database access, migrations, sessions and middleware.
The reusable framework code was extracted into a separate Composer package, [php-mvc-framework-core](https://github.com/okarabudka/php-mvc-framework-core) (`akrbdk/php-mvc-framework-core` on Packagist); this repository is the application that uses it.

Not tested in production. Use it at your own risk.

## Features

- Routes for `/`, `/contacts`, `/login`, `/register`, `/logout` and `/profile` (GET and POST)
- User registration with password hashing (`password_hash`) and login with `password_verify`
- Session-based authentication; `/profile` is protected by `AuthMiddleware`
- Form models (`LoginForm`, `ContactForm`, `User`) with rule-based validation
- Views with two layouts (`main`, `auth`) and Bootstrap 5 styling
- Database migrations in `migrations/`, applied by `php migrations.php`
- Configuration from `.env` via `vlucas/phpdotenv`

## Tech stack

- PHP 8.1 (Docker image `php:8.1-apache`)
- MySQL 8
- Composer, `vlucas/phpdotenv`, `akrbdk/php-mvc-framework-core`
- Docker Compose
- Bootstrap 5 (CDN)

## Architecture

- `public/index.php` is the front controller: it loads `.env`, creates `Application` from the core package and registers routes.
- `app/controllers/` contains `SiteController` and `AuthController`; controllers register middleware in their constructor.
- `app/models/` contains form and database models that extend the core `Model` / `UserModel` classes.
- `views/` contains PHP templates and layouts; `views/_error.php` renders errors.
- `migrations/` contains numbered migration classes with `up()` / `down()` methods.

## Getting started

```bash
cp .env.example .env
docker compose up -d
docker compose exec app composer install
docker compose exec app php migrations.php
```

Then open http://127.0.0.1:8080.

The MySQL credentials in `.env.example` match the `db` service in `docker-compose.yml`. Inside Docker the database host is the service name `db`, so adjust `DB_DSN` if the connection to `localhost` fails.

## Testing

There are no automated tests.

## Status

Finished learning project (2023), not maintained.

## License

MIT, see [LICENSE](LICENSE).
