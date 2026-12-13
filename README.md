PHP Intl Normalizer
===================

[![CI](https://github.com/Ang3/php-intl-normalizer/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/Ang3/php-intl-normalizer/actions/workflows/ci.yml)
[![PHP Version Require](https://poser.pugx.org/ang3/php-intl-normalizer/require/php)](https://packagist.org/packages/ang3/php-intl-normalizer)
[![Latest Stable Version](https://poser.pugx.org/ang3/php-intl-normalizer/v/stable)](https://packagist.org/packages/ang3/php-intl-normalizer)
[![Latest Unstable Version](https://poser.pugx.org/ang3/php-intl-normalizer/v/unstable)](https://packagist.org/packages/ang3/php-intl-normalizer)
[![Total Downloads](https://poser.pugx.org/ang3/php-intl-normalizer/downloads)](https://packagist.org/packages/ang3/php-intl-normalizer)
[![License](https://poser.pugx.org/ang3/php-intl-normalizer/license)](https://packagist.org/packages/ang3/php-intl-normalizer)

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
