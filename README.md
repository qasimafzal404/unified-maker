# Laravel Unified Maker 🚀

A powerful Laravel Artisan command to generate multiple architectural layers (Models, Controllers, Services, DTOs, Repositories, etc.) in a single step.

[![Latest Stable Version](https://img.shields.io/packagist/v/qasim404/unified-maker.svg)](https://packagist.org/packages/qasim404/unified-maker)
[![Total Downloads](https://img.shields.io/packagist/dt/qasim404/unified-maker.svg)](https://packagist.org/packages/qasim404/unified-maker)
[![License](https://img.shields.io/packagist/l/qasim404/unified-maker.svg)](https://packagist.org/packages/qasim404/unified-maker)

## 📦 Installation

You can install the package via composer:

```bash
composer require qasim404/unified-maker
```

The package will automatically register itself using Laravel's package discovery.

## 🚀 Usage

Generate everything you need for a new feature with one command:

```bash
php artisan make:unified User -c -m -d -s -r -i -g -t -R
```

### Supported Options:

| Shortcut | Long Option | Description |
| :--- | :--- | :--- |
| `-c` | `--controller` | Generate a Controller |
| `-m` | `--model` | Generate a Model |
| `-d` | `--dto` | Generate a Data Transfer Object (DTO) |
| `-s` | `--service` | Generate a Service Class |
| `-r` | `--repository` | Generate a Repository Class |
| `-i` | `--interface` | Generate an Interface |
| `-g` | `--migration` | Generate a Database Migration |
| `-t` | `--trait` | Generate a Trait |
| `-R` | `--request` | Generate a Form Request |

### Custom Paths
You can also specify custom directories for your files:

```bash
php artisan make:unified User -s --service-path="Core/Logic"
```
*Creates: `app/Core/Logic/UserService.php`*

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## 👨‍💻 Credits
- [Qasim Afzal](https://github.com/qasimafzal404)
