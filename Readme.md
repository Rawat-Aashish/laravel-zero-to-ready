# Laravel Zero to Ready

**Laravel Zero to Ready** is a Laravel package that automates the initial project setup. With a single command, it configures essential features like localization, API versioning, and exception handling, saving you hours of repetitive work.


## 🚀 Why This Package?

Every time I started a new Laravel project, I found myself doing the same initial setup—localization, API versioning, exception handling, stubs, and more. While not mandatory, these are things you always end up needing at some point.

Setting them up manually took me 1-2 hours every time. And being a typical programmer, my first thought was: *"Why not automate this?"* (even if the automation itself takes more time to build! 😂).

So here we are! I created **Laravel Zero to Ready**, a package that lets you set up all these essentials with a single command. No more wasting time—just run the setup and start coding! 🎉

A huge thanks to [mazimez's Laravel Hands-On repo](https://github.com/mazimez/laravel-hands-on), which helped me a lot in learning Laravel and coding this package. 🙌

## 📦 What's Included?

From the vast pool of possible setups, I've included the most essential ones (for now):

- 🌍 **Localization** (because supporting multiple languages is always a good idea!)
- 🔥 **Exception Handling** (so your API errors don't look like a mess)
- 🔄 **API Versioning** (because you never know when you'll need v2!)

## ⚡ Installation

To install this package in your Laravel project, follow these steps:

### 1️⃣ Require the Package

Run the following command to install the package:

```sh
composer require --dev kakarot/laravel-initial-setup
```

It supports Laravel 11, 12 and 13. The setup copies everything into your app, so the package is only needed while you run it.

### 2️⃣ Run the Setup Command

Once installed, simply run:

```sh
php artisan project:setup
```

And that's it! Your Laravel project is now pre-configured with localization, exception handling, and API versioning. 🎉

The command adds these files to your app, and they're yours to change:

| File | What it does |
|---|---|
| `app/Http/Middleware/HandleLocalization.php` | Switches the locale from the `X-App-Locale` header |
| `app/Support/ExceptionHandler.php` | Returns exceptions on `api/*` routes as JSON |
| `app/Support/RouteHandler.php` | Loads `routes/api/v1.php` and `routes/api/v2.php` under `api/v1` and `api/v2` |
| `app/Traits/ApiResponser.php` | `successResponse()` and `errorResponse()` for your controllers |
| `config/laravel-setup.php` | The supported locales, and switches to turn each feature off |
| `lang/en/messages.php`, `lang/sv/messages.php` | Example translations |
| `routes/api/v1.php`, `routes/api/v2.php` | Your versioned API routes |

It also wires them into `bootstrap/app.php`. Running it again keeps the files you've changed; use `php artisan project:setup --force` to overwrite them.

### ⬆️ Upgrading from 1.x or 2.x

Versions before 3.0 wired the package's own classes into `bootstrap/app.php`. They still work in 3.x, but are deprecated and will be removed in 4.0. To switch to copies your app owns:

1. Update the package: `composer require --dev kakarot/laravel-initial-setup:^3.0`
2. Run `php artisan project:setup` again. It points `bootstrap/app.php` at the new classes, and removes the unused copies older versions left in `app/Traits` and `app/Http/Middleware`.
3. If you have a `resources/lang` folder from the old setup, move `en/messages.php` and `sv/messages.php` from it into `lang/` and delete it. While `resources/lang` exists, Laravel ignores your `lang/` folder.

## 🛠️ Future Enhancements

This package is just the beginning! I plan to add more common setup features over time, like stubs, multiple migration at a time, and more. Stay tuned! 🚀

## 🤝 Contributing

Found a bug or have an idea for improvement? Feel free to open an issue or submit a pull request. Let's make Laravel project setup even smoother together! 💡

See [CONTRIBUTING.md](CONTRIBUTING.md) for how to run the tests and send a pull request.

## 📄 License

Laravel Zero to Ready is open-source software licensed under the [MIT license](LICENSE).

---

Happy Coding! 🚀

