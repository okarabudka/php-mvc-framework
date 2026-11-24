# PHP MVC Framework

[![CI](https://github.com/okarabudka/php-mvc-framework/actions/workflows/ci.yml/badge.svg)](https://github.com/okarabudka/php-mvc-framework/actions/workflows/ci.yml)

A small web application (home page, contact form, registration, login and a protected profile) built on
[php-mvc-framework-core](https://github.com/okarabudka/php-mvc-framework-core), an MVC framework core written from
scratch. One command starts it with a MySQL database, migrations and a demo user.

## Why it exists

The core library shows how an MVC framework works inside: routing, request and response, models with validation,
views, migrations, sessions and middleware. This application shows the same pieces from the user's side: how a
project is laid out on top of such a core, how controllers, form models and templates work together, and how the
whole thing is tested and run in Docker.

It is also a refactoring case study. I wrote it in May 2023 as a learning project, together with the core, and
refactored it in 2026, step by step and in small commits, to the way I would build it today: PHP 8.5, core 3.0,
escaped output, CSRF protection, a one-command Docker setup, tests and CI. The 2023 code is kept as the tag
[`2023-original`](https://github.com/okarabudka/php-mvc-framework/tree/2023-original); the full change is one click away:
[compare `2023-original` with `main`](https://github.com/okarabudka/php-mvc-framework/compare/2023-original...main). The table under
[Refactoring steps](#refactoring-steps) links each problem in the 2023 code to the commit that solved it and says
why. The core library has [its own table](https://github.com/okarabudka/php-mvc-framework-core#refactoring-steps).

## What you get

**A working app in one command.** `make up` builds the PHP 8.5 Apache image, starts MySQL 8.4, waits until the
database is healthy, installs dependencies, runs the migrations and creates a demo user. You only need Docker and
make.

**The usual web app flows.** Registration with validation (required fields, email format, unique email, password
length and confirmation) and password hashing, login with `password_verify`, session-based authentication, a profile
page that only logged-in users can open (403 otherwise), a contact form with flash messages, and an error page for
404/403/500.

**Safe by default.** Templates and form fields HTML-escape everything they print; internal error messages are logged,
not shown. Every form carries a CSRF token and every POST without it is rejected; logout is a POST. The login form
gives the same answer for an unknown email and a wrong password, the session id changes on login, and the email is
unique in the database, not only in the validation.

**Tests and checks.** PHPUnit tests for the form models and for every controller action, run through the real
routes and views on SQLite. PHPStan at level max including the tests, PHP CS Fixer, and in GitHub Actions also a
Docker smoke test that logs in as the demo user, and a secret scan.

## How to use it

```bash
git clone https://github.com/okarabudka/php-mvc-framework.git && cd php-mvc-framework
make up
```

Open http://localhost:8080 and log in with the demo user:

| Email              | Password        |
|--------------------|-----------------|
| `demo@example.com` | `demo-password` |

If port 8080 (app) or 3307 (MySQL) is taken, change `HTTP_PORT` or `DB_PORT` in `.env` and run `make up` again.
`.env` is created from `.env.example` on the first run.

### Day-to-day work

| Target         | What it does                                                       |
|----------------|--------------------------------------------------------------------|
| `make up`      | Build and start containers, install dependencies, migrate and seed |
| `make down`    | Stop and remove containers (the database volume is kept)           |
| `make logs`    | Follow the container logs                                          |
| `make sh`      | Open a shell in the app container                                  |
| `make migrate` | Apply database migrations                                          |
| `make seed`    | Create the demo user (does nothing if it exists)                   |
| `make test`    | Run the PHPUnit tests                                              |
| `make stan`    | Run PHPStan                                                        |
| `make cs`      | Check code style                                                   |
| `make fix`     | Fix code style                                                     |
| `make check`   | Code style, PHPStan and tests                                      |
| `make help`    | List all targets                                                   |

Step debugging with Xdebug is opt-in: `docker compose build --build-arg INSTALL_XDEBUG=true app`.

## Refactoring steps

In order of the commits. Each step left the application working; from step 5 on, the tests proved it.

| # | Problem in the 2023 code | What was done | Why | Commit |
|---|--------------------------|---------------|-----|--------|
| 1 | Directories `app/controllers`, `app/models` while the namespaces are `App\Controllers`, `App\Models` | Directories cased like the namespaces | Autoloading failed on Linux | [75a5fd8](https://github.com/okarabudka/php-mvc-framework/commit/75a5fd807e17d04f11d61b8f74e9df8410534a80) |
| 2 | **XSS:** templates printed values unescaped (`Welcome <?= $name ?>`), the error page printed any exception message, including SQL and paths; controllers redirected with `exit` | Core 2.0 and PHP 8.5: escaping on output in every template, messages only for HTTP errors, redirects through the `Response`, shared `bootstrap.php` and `routes.php` | A name chosen at registration could run JavaScript in every visitor's browser; internals do not belong in a response | [b717b62](https://github.com/okarabudka/php-mvc-framework/commit/b717b62287496a1a5da96b7bd598339a69a79fd5) |
| 3 | Nobody could log in without registering first | `seed.php` creates a demo user once | A reviewer should see the protected pages in a minute | [f426d11](https://github.com/okarabudka/php-mvc-framework/commit/f426d1150aeae2018856ef71dfed62b42a2443e2) |
| 4 | The Docker image pinned Xdebug 3.1.5, which no longer builds; no database healthcheck; Laravel leftovers in `.env.example` | PHP 8.5 Apache image, MySQL 8.4 with a healthcheck, ports from `.env`, `make up` that migrates and seeds | A project nobody can run cannot be reviewed or changed safely | [cb2952b](https://github.com/okarabudka/php-mvc-framework/commit/cb2952b63ac7690519624f07fc107fe6d73fd50c) |
| 5 | No tests | PHPUnit tests for the form models and every controller action, through the real routes and views on SQLite; PHPStan level max, PHP CS Fixer | A safety net for the following steps | [2dcf3fe](https://github.com/okarabudka/php-mvc-framework/commit/2dcf3fe4210b9ba17731234b922790b1c42716c8) |
| 6 | Nothing ran the checks automatically | GitHub Actions: code style, PHPStan, tests, a Docker smoke test that logs in as the demo user, gitleaks; Dependabot | Every push is verified the same way | [1605381](https://github.com/okarabudka/php-mvc-framework/commit/1605381a8c358ff203cae61bcc7e23cc51258b33) |
| 7 | **No CSRF protection;** a `{{content}}` typed as a name was replaced by the page in the layout | Core 3.0: a token in every form, checked for every POST; layouts print `$content` | Any website could post forms in a logged-in user's name | [4111720](https://github.com/okarabudka/php-mvc-framework/commit/411172027e4a8d7561b78cadfef16612003bdabf) |
| 8 | Logout was a GET link | A POST form with the CSRF token | A link or an image on any page, or a browser prefetching links, logged the user out | [5ce3a97](https://github.com/okarabudka/php-mvc-framework/commit/5ce3a971688be2c3e7c01fb67a4bb764fa6d25bb) |
| 9 | The login said "User does not exist with this email" and answered unknown emails faster | One message for both cases; unknown emails are checked against a dummy hash | The form told anyone which addresses have an account | [f03b1d9](https://github.com/okarabudka/php-mvc-framework/commit/f03b1d9e814cd6d6512296fa6b87c83a42502b33) |
| 10 | The `User` entity held `confirmPassword`, the registration rules and hashing in `save()`, which hashed the hash on every further save | **Extract Class:** `RegisterForm` validates the input and creates the user | The table row and the form input change for different reasons | [ac096fb](https://github.com/okarabudka/php-mvc-framework/commit/ac096fbd2d8262767845c3d661f9945bff610517) |
| 11 | Passwords were limited to 24 characters | Up to 64 | Long passphrases are the strong kind of password | [f4c1b1d](https://github.com/okarabudka/php-mvc-framework/commit/f4c1b1da7c99560421b64a55365ebd80c3a9aae3) |
| 12 | `users.email` was unique only in the validation | A unique index (migration `m0003`) | Two registrations at the same time both passed the check | [432601d](https://github.com/okarabudka/php-mvc-framework/commit/432601d08ab589bdb8b7fd92d5f70ea5bf6206c1) |
| 13 | The Apache vhost had `Options Indexes` for all of `/var/www` | Only `public/`, no directory listings | A directory without an index file was listed | [acb6223](https://github.com/okarabudka/php-mvc-framework/commit/acb6223f5d156bba6ffbe0cb4a541005d2157a6c) |
| 14 | Bootstrap 5.3.0-alpha3 | Bootstrap 5.3.8 with updated integrity hashes | An alpha release gets no fixes | [357d32c](https://github.com/okarabudka/php-mvc-framework/commit/357d32c45ba3f5dbabedc5060b3493a33e14ebe6) |

Kept on purpose: the pages, the URLs (except that `/logout` now only accepts POST) and the Yii-like structure of the
core, so the change stays a refactoring and not a rewrite.

## Architecture

```
public/index.php ─▶ bootstrap.php (.env, Application) ─▶ routes.php ─▶ Application::run()
                                                                         │
             Router ─▶ AuthMiddleware ─▶ SiteController / AuthController ─▶ models ─▶ views in layouts
```

| Path               | Contents                                                                          |
|--------------------|-----------------------------------------------------------------------------------|
| `public/index.php` | Front controller                                                                  |
| `bootstrap.php`    | Loads `.env` and creates the `Application`; shared by the web, migrations and seed |
| `routes.php`       | All routes, also used by the tests                                                |
| `app/Controllers/` | `SiteController` (home, contacts), `AuthController` (register, login, logout, profile) |
| `app/Models/`      | `User` (database model), `RegisterForm`, `LoginForm`, `ContactForm`               |
| `views/`           | Templates, the `main` and `auth` layouts and the error page                       |
| `migrations/`      | Numbered migrations, applied by `php migrations.php`                              |
| `seed.php`         | Creates the demo user                                                             |
| `tests/`           | Model and controller tests                                                        |
| `docker/`          | PHP 8.5 Apache image and MySQL configuration                                      |

The framework classes come from `okarabudka/php-mvc-framework-core` `^3.0`; its README explains the request cycle.

## Testing

```bash
make test
```

The tests boot the application with the real routes and views on a temporary SQLite database, so they need neither
MySQL nor network. Each request in a test creates a fresh `Application`, as a real request does, while the session
and the database carry over between requests.

## Status

Maintained as a refactoring case study. It is a demo, not a production application: the contact form does not send
mail, and there is no rate limiting on the login, no email confirmation and no password reset.

## License

MIT, see [LICENSE](LICENSE).
