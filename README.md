# Legaci starter app

A new API built on [Legaci](https://github.com/legaciphp/framework), an API-first PHP framework on Symfony components.

```bash
composer create-project legaci/legaci my-api
cd my-api
php legaci serve
curl http://127.0.0.1:8000/
```

## Layout

A Legaci app is a set of business domains, and each domain is a set of modules. Each module owns its routes, input and output classes, services, migrations, and tests, and other modules may use only its `Contracts\` and `Events\` classes. A module may depend on a module in another domain only when its domain lists that domain. `php legaci modules:check` enforces both. Inside a module, code is grouped by feature, and controllers declare their routes with attributes.

| Path | Purpose |
| --- | --- |
| `domains/Identity/` | The starter's domain, with `IdentityDomain.php` declaring its prefix, host, and the domains it depends on |
| `domains/Identity/Accounts/` | The starter's module: users, API tokens, and `GET /me` |
| `domains/<Domain>/<Name>/src/` | A module's code (namespace `<Name>\`), with `<Name>Module.php` declaring its prefix, dependencies, and event listeners |
| `domains/<Domain>/<Name>/database/migrations/` | The module's SQL migrations |
| `domains/<Domain>/<Name>/tests/` | The module's tests |
| `kernel/` | Shared foundations any module may use, such as money (namespace `Kernel\`); it may use no module |
| `app/` | App-wide code only: the status endpoint, commands, and service providers |
| `bootstrap/app.php` | Configures the application: modules, routing, middleware |
| `config/` | Config files, read with `config('app.name')` |
| `public/index.php` | HTTP entry point |
| `storage/` | Logs, cache, and the SQLite database |
| `legaci` | The command-line tool: `php legaci list` |

`php legaci make:module Commerce/Billing` creates the Billing module in a new Commerce domain, then `php legaci make:controller Billing/Invoices/InvoiceController` adds a controller to it.

Run `php legaci migrate` to create the SQLite database with its `users` and `api_tokens` tables, then `php legaci accounts:demo-user` to add a user to try the API with; it prints the user's email and a new random password. `POST /auth/login` with `{"email": ..., "password": ...}` returns a bearer token and the user, `GET /me` with `Authorization: Bearer <token>` returns that user, and `POST /auth/logout` revokes the token. `php legaci token:create 1` issues a token for user 1 without a password.

Your API's OpenAPI document is served at `/openapi.json`, generated from your controllers and input and output classes. `php legaci openapi:export --output=openapi.json` writes it to a file. `php legaci sdk:typescript --output=sdk/client.ts` generates a typed TypeScript client from it.

When you deploy, run `php legaci optimize` to cache your routes; `php legaci optimize:clear` removes the cache. In production, run it under [FrankenPHP](https://frankenphp.dev)'s worker mode, which boots the app once and keeps it in memory: `frankenphp php-server --root public --worker public/index.php`. `public/index.php` detects worker mode by itself, and the same file still works under PHP-FPM or `php legaci serve`.

Run the tests with `composer test`.
