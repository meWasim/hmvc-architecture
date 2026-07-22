# Test module

Example module used to verify module route loading and lifecycle commands.

## Status

Enabled by default. Use `php artisan module:disable test` to disable it and
`php artisan module:enable test` to enable it again.

## Routes

| Method | URI | Purpose |
| --- | --- | --- |
| `GET` | `/test` | Verifies that routes from an enabled module are registered. |

## Structure

- `Routes/web.php` contains browser routes.
- `Routes/api.php` is reserved for API routes.
- `Http/Controllers` contains module controllers.
- `Services`, `Repositories`, and `Models` hold module application and data logic.

This module is an implementation example; replace it with a domain-specific module when building product functionality.
