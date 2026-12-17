# Legaci starter app

A new API built on [Legaci](https://github.com/legaciphp/framework), an API-first PHP framework on Symfony components.

```bash
composer create-project legaci/legaci my-api
cd my-api
php artisan serve
curl http://127.0.0.1:8000/
```

Until `legaci/legaci` is on Packagist, clone this repository and run `composer install` and `cp .env.example .env` instead.

## Layout

| Path | Purpose |
| --- | --- |
| `app/` | Your code (`App\` namespace): controllers, providers, commands |
| `bootstrap/app.php` | Configures the application: routes, middleware, providers |
| `bootstrap/providers.php` | Service providers to register |
| `config/` | Config files, read with `config('app.name')` |
| `routes/api.php` | HTTP routes |
| `routes/console.php` | Closure commands |
| `public/index.php` | HTTP front controller |
| `artisan` | Console entry point |

Run the tests with `composer test`.
