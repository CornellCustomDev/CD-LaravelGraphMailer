# Contributing

**Contributions are welcome!**

This package follows the same approach to contribution as the [Laravel Starter Kit](https://github.com/CU-CommunityApps/CD-LaravelStarterKit/blob/main/CONTRIBUTING.md). Please see that document for more information.

## Local Development Setup

```shell
composer install
```

## Testing

Tests cover registering the mailer and the `mail:test` command. They do not call Microsoft Graph; check a real send
with `php artisan mail:test` in an application.

```bash
./vendor/bin/phpunit
```

## Development Standards

Please follow the goals and style [outlined in the Laravel Starter Kit](https://github.com/CU-CommunityApps/CD-LaravelStarterKit/blob/main/CONTRIBUTING.md#development-standards).

Linting is run with Laravel Pint:

```bash
./vendor/bin/pint
```
