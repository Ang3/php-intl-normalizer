PHP Intl Normalizer
===================

[Normalizers](https://github.com/Ang3/php-normalizer) of **countries**, **currencies** and **languages** to their ISO
codes — from codes, symbols, aliases or names in any locale — with the data of
[symfony/intl](https://symfony.com/doc/current/components/intl.html), which follows the ISO standards.

Installation
------------

```bash
composer require ang3/php-intl-normalizer
```

Requires PHP >= 8.2 and the `intl` extension.

Usage
-----

```php
use Ang3\Component\Normalizer\Intl\Country\CountryNormalizer;
use Ang3\Component\Normalizer\Intl\Currency\CurrencyNormalizer;
use Ang3\Component\Normalizer\Intl\Language\LanguageNormalizer;

(new CountryNormalizer())->normalize('Allemagne');  // "DE"
(new CurrencyNormalizer())->normalize('euros');     // "EUR"
(new LanguageNormalizer())->normalize('Français');  // "fr"
```

In a pipeline of the [PHP ETL Engine](https://github.com/Ang3/php-etl-engine), register them with
`ang3/php-etl-normalizer-transformer`:
`NormalizerTransformers::register($builder, ['country' => CountryNormalizer::class, 'currency' => CurrencyNormalizer::class])`.

Documentation
-------------

  * 🇬🇧 [English](docs/en/index.md)
  * 🇫🇷 [Français](docs/fr/index.md)
