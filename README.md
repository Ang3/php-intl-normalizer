PHP ETL — Intl transformers
===========================

Transformers of the [PHP ETL Engine](https://github.com/Ang3/php-etl-engine) normalizing **countries**, **currencies**
and **languages** to their ISO codes — from codes, symbols, aliases or names in any locale — with the data of
[symfony/intl](https://symfony.com/doc/current/components/intl.html), which follows the ISO standards.

Installation
------------

```bash
composer require ang3/php-etl-intl-transformer
```

Requires PHP >= 8.2 and the `intl` extension.

Usage
-----

```php
use Ang3\Component\ETL\Bridge\Intl\IntlTransformers;
use Ang3\Component\ETL\Metadata\ComponentMetadata;
use Ang3\Component\ETL\Pipeline\PipelineBuilder;

$builder = PipelineBuilder::create()->writer($writer);

foreach (IntlTransformers::all() as $transformer) {
    $builder->addTransformer($transformer);
}

// "Allemagne", "DEU", "de" → "DE"
new ComponentMetadata('country', ['locales' => ['en', 'fr']]);
// "€", "euros", "eur" → "EUR"
new ComponentMetadata('currency');
// "Français", "fra" → "fr"
new ComponentMetadata('language');
```

Documentation
-------------

  * 🇬🇧 [English](docs/en/index.md)
  * 🇫🇷 [Français](docs/fr/index.md)
