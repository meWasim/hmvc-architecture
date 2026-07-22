# Module system

Application modules live in `app/Modules/<ModuleName>`. The module system loads configuration, routes, views, translations, migrations, and a module-specific service provider for each enabled module.

## Module metadata

Every module requires `module.json`:

```json
{
  "name": "Students",
  "description": "Student admission and profile management.",
  "enabled": true,
  "version": "1.0.0"
}
```

`enabled` is the single source of truth for module lifecycle state. When it is `false`, the module's routes, configuration, migrations, views, translations, and provider are not loaded.

`name` must match the directory and the module service-provider naming convention. `description` is required project documentation: it should state the module's business responsibility, not its implementation details.

## Creating a module

```bash
php artisan make:module Students --description="Student admission and profile management."
```

New modules start enabled and include a `README.md`. Update that README whenever you add a public route, permission, configuration key, external dependency, scheduled task, queue job, or important business rule.

## Enable and disable

```bash
php artisan module:disable students
php artisan module:enable students
php artisan module:list
```

The enable and disable commands clear Laravel's route cache automatically. Run `php artisan route:list` after changing routes or module state to confirm the route registration.

`module:list` shows every discovered module, including disabled ones, with its version and description. Module names are case-insensitive in enable and disable commands.

## Routes

- Add browser routes to `Routes/web.php`.
- Add API routes to `Routes/api.php`.
- Document every public endpoint in the module README with method, URI, authorization, request fields, and response shape.

Module route files are loaded directly. They do not receive an automatic URI prefix; a route defined as `/students` is available at `/students`.

## Standard module folders

| Folder | Use |
| --- | --- |
| `Config` | Module configuration files. |
| `Database/Migrations` | Module database schema migrations. |
| `Http/Controllers` | Web and API request controllers. |
| `Http/Requests` | Request validation. |
| `Models` | Eloquent models. |
| `Services` | Application/business services. |
| `Repositories` | Persistence/query abstractions. |
| `Routes` | Web and API route definitions. |
| `Resources/views` | Blade views. |
| `Resources/lang` | Translation files. |
| `Providers` | Module service provider. |
| `Tests` | Module feature and unit tests. |

## Documentation checklist

Before merging a module change, update its README when the change adds or modifies:

- module purpose or ownership;
- routes or API contracts;
- permissions or roles;
- database migrations or data-impacting behavior;
- configuration or environment variables;
- jobs, events, listeners, scheduled tasks, notifications, or external services;
- setup, rollout, or rollback requirements.
