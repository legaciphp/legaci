# Legaci starter app

A new API built on [Legaci](https://github.com/legaciphp/framework), an API-first PHP framework on Symfony components.

```bash
composer create-project legaci/legaci my-api
cd my-api
php legaci serve
curl http://127.0.0.1:8000/
```

Until `legaci/legaci` is on Packagist, clone this repository and run `composer install` and `cp .env.example .env` instead.

## Layout

A Legaci app is a set of modules. Each module in `modules/` owns its routes, input and output classes, services, migrations, and tests, and other modules may use only its `Contracts\` and `Events\` classes. `php legaci modules:check` enforces that. Inside a module, code is grouped by feature, and controllers declare their routes with attributes.

| Path | Purpose |
| --- | --- |
| `modules/Accounts/` | The starter's module: users, API tokens, and `GET /me` |
| `modules/<Name>/src/` | The module's code (namespace `<Name>\`), with `<Name>Module.php` declaring its prefix, dependencies, and event listeners |
| `modules/<Name>/database/migrations/` | The module's SQL migrations |
| `modules/<Name>/tests/` | The module's tests |
| `kernel/` | Shared foundations any module may use, such as money (namespace `Kernel\`); it may use no module |
| `app/` | App-wide code only: the status endpoint, commands, and service providers |
| `bootstrap/app.php` | Configures the application: modules, routing, middleware |
| `config/` | Config files, read with `config('app.name')` |
| `public/index.php` | HTTP entry point |
| `storage/` | Logs, cache, and the SQLite database |
| `legaci` | The command-line tool: `php legaci list` |

`php legaci make:module Billing` creates a module, then `php legaci make:controller Billing/Invoices/InvoiceController` adds a controller to it.

Run `php legaci migrate` to create the SQLite database with its `users` and `api_tokens` tables. `php legaci token:create 1` issues a token for user 1, and `GET /me` with `Authorization: Bearer <token>` returns that user.

Your API's OpenAPI document is served at `/openapi.json`, generated from your controllers and input and output classes. `php legaci openapi:export --output=openapi.json` writes it to a file. `php legaci sdk:typescript --output=sdk/client.ts` generates a typed TypeScript client from it.

When you deploy, run `php legaci optimize` to cache your routes; `php legaci optimize:clear` removes the cache. In production, run it under [FrankenPHP](https://frankenphp.dev)'s worker mode, which boots the app once and keeps it in memory: `frankenphp php-server --root public --worker public/index.php`. `public/index.php` detects worker mode by itself, and the same file still works under PHP-FPM or `php legaci serve`.

Run the tests with `composer test`.
