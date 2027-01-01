# Contributing

Thanks for helping make Laravel Zero to Ready better! Bug reports, ideas and pull requests are all welcome.

## Reporting a bug or suggesting an idea

- For a bug, open an issue with your Laravel and PHP versions, the command you ran, what happened and what you expected. If `php artisan project:setup` went wrong, include your `bootstrap/app.php`.
- For a new feature or a bigger change, open an issue first, so we can agree on the approach before you write the code.

## Setting up

You need PHP 8.2 or newer and Composer. Fork the repository, then:

```sh
git clone https://github.com/<your-username>/laravel-zero-to-ready.git
cd laravel-zero-to-ready
composer install
composer test
```

### Testing with a specific Laravel version

GitHub Actions runs the tests on PHP 8.2 to 8.4 with Laravel 11, 12 and 13 (Laravel 13 needs PHP 8.3 or newer). To run them locally with one Laravel version, require it with the matching Testbench version:

| Laravel | Testbench |
|---|---|
| 11 | 9 |
| 12 | 10 |
| 13 | 11 |

```sh
composer require "laravel/framework:12.*" --no-update
composer require --dev "orchestra/testbench:10.*" --no-update
composer update
composer test
```

Laravel 11 is end-of-life, and Composer refuses to install it because of its security advisories. For Laravel 11, run `composer config audit.block-insecure false` first. Don't commit these changes to `composer.json`.

### Trying your changes in a Laravel app

Add your clone to a Laravel app as a path repository, then run the setup. If you changed `composer.json` to test another Laravel version, undo that first, or the app will try to install that version too.

```sh
composer config repositories.zero-to-ready '{"type": "path", "url": "../laravel-zero-to-ready"}'
composer require --dev kakarot/laravel-initial-setup:@dev
php artisan project:setup
```

## Sending a pull request

- Branch from `main`, and keep each pull request to one change.
- Add or update tests for what you change. The setup command's changes to `bootstrap/app.php` are tested against the real files from fresh Laravel 11, 12 and 13 apps in `tests/fixtures/bootstrap-app`. When a new Laravel version changes that file, add its version there.
- Make sure `composer test` passes. The tests run on every pull request.
- Update the README when you change what the package does.
- Follow the style of the code around your change.
- Describe what you changed and why, and link the issue if there is one (for example `Closes #12`).
