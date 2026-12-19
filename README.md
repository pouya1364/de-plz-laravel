# de-plz for Laravel

[![CI](https://github.com/pouya1364/de-plz-laravel/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/pouya1364/de-plz-laravel/actions/workflows/ci.yml)
[![Latest version](https://img.shields.io/packagist/v/pouya1364/de-plz-laravel.svg)](https://packagist.org/packages/pouya1364/de-plz-laravel)
[![Total downloads](https://img.shields.io/packagist/dt/pouya1364/de-plz-laravel.svg)](https://packagist.org/packages/pouya1364/de-plz-laravel)
[![PHP version](https://img.shields.io/packagist/dependency-v/pouya1364/de-plz-laravel/php.svg)](https://packagist.org/packages/pouya1364/de-plz-laravel)
[![License](https://img.shields.io/packagist/l/pouya1364/de-plz-laravel.svg)](LICENSE)

A Laravel validation rule for German postal codes (Postleitzahlen, PLZ), with an optional check that the PLZ is in a given federal state. Built on [pouya1364/de-plz](https://packagist.org/packages/pouya1364/de-plz).

## Installation

```bash
composer require pouya1364/de-plz-laravel
```

Requires PHP 8.2 or newer and Laravel 12 or 13. The service provider is discovered automatically.

## Usage

```php
use Pouya1364\DePlz\GermanState;
use Pouya1364\DePlzLaravel\GermanPlz;

$request->validate([
    'plz' => ['required', new GermanPlz],
]);

// Only accept PLZs in Berlin
$request->validate([
    'plz' => ['required', new GermanPlz(state: GermanState::BE)],
]);
```

- The value must be a string. An integer is rejected because it cannot hold the leading zero of a PLZ such as `01067`.
- As with most Laravel rules, an empty string passes unless you add `required`.
- The rule checks the format and the assigned range `01001`–`99998`, not whether the specific PLZ exists.
- A few PLZs serve places in two states, but only one of them is accepted by `state`. For example, `21039` counts as Hamburg, although it also covers places in Schleswig-Holstein. See the [accuracy notes](https://www.npmjs.com/package/de-plz) before you use `state` to turn customers away.

## Messages

English and German messages are included. To change them or add a language, publish them to `lang/vendor/de-plz`:

```bash
php artisan vendor:publish --tag=de-plz-lang
```

## License

MIT © pouya1364. The postal code data comes from [GeoNames](https://www.geonames.org), licensed under [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/).
