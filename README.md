# Laravel tasks demo

Small Laravel app (Arabic RTL page + JSON API) for a task list.

- Model + migration + factory: `app/Models/Task.php`, `database/migrations/*_create_tasks_table.php`, `database/factories/TaskFactory.php`
- REST API (`apiResource`): `routes/api.php`, `app/Http/Controllers/TaskController.php` (validation, 201/422/204 responses)
- Web page with Blade: `routes/web.php`, `resources/views/tasks.blade.php`
- Tests (PHPUnit feature tests, 4 tests): `tests/Feature/TaskApiTest.php`

These files are the app code on top of a fresh Laravel install. GitHub Actions (`.github/workflows/test.yml`) creates a fresh Laravel project, copies this code in, enables the API routes, runs migrations and `php artisan test`.

Run locally: `composer create-project laravel/laravel app`, copy these folders in, add `api: __DIR__.'/../routes/api.php',` to `withRouting` in `bootstrap/app.php`, then `php artisan migrate` and `php artisan serve`.

By Ahmed Sayed, A.S. Digital Studio.
