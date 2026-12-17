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

Group each feature's code in its own folder under `app/`, such as `app/Users/`. Controllers declare their routes with attributes, so there's no routes file to keep in sync. `php legaci make:controller Users/UserController` creates one.

| Path | Purpose |
| --- | --- |
| `app/` | Your code (`App\` namespace), one folder per feature |
| `app/Console/Commands/` | Commands for the `legaci` tool, discovered automatically |
| `app/Providers/` | Service providers that bind services into the container |
| `bootstrap/app.php` | Configures the application: routing, middleware |
| `bootstrap/providers.php` | Service providers to register |
| `config/` | Config files, read with `config('app.name')` |
| `database/migrations/` | SQL migrations, run with `php legaci migrate` |
| `public/index.php` | HTTP entry point |
| `storage/` | Logs, cache, and the SQLite database |
| `legaci` | The command-line tool: `php legaci list` |

Run `php legaci migrate` to create the SQLite database with its `users` and `api_tokens` tables. `php legaci token:create 1` issues a token for user 1, and `GET /me` with `Authorization: Bearer <token>` returns that user.

Your API's OpenAPI document is served at `/openapi.json`, generated from your controllers and input and output classes. `php legaci openapi:export --output=openapi.json` writes it to a file. `php legaci sdk:typescript --output=sdk/client.ts` generates a typed TypeScript client from it.

When you deploy, run `php legaci optimize` to cache your routes; `php legaci optimize:clear` removes the cache. In production, run it under [FrankenPHP](https://frankenphp.dev)'s worker mode, which boots the app once and keeps it in memory: `frankenphp php-server --root public --worker public/index.php`. `public/index.php` detects worker mode by itself, and the same file still works under PHP-FPM or `php legaci serve`.

Run the tests with `composer test`.
