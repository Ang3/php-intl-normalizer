<?php

/*
 * This file is part of package ang3/php-etl-intl-transformer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\ETL\Bridge\Intl;

use Ang3\Component\ETL\Options\OptionsSchema;
use Symfony\Component\Intl\Countries;

/**
 * Normalizes a country to its ISO 3166-1 code, from an alpha-2 code ("fr"), an alpha-3 code ("FRA"), an alias or its name
 * in the configured locales ("Allemagne", "Germany"...).
 *
 * - "output": "alpha2" (default), "alpha3" or "name" (in "output_locale");
 * - "locales": the locales of the names to recognize (["en", "fr"] by default);
 * - "aliases": other names, e.g. {"Métropole": "FR"};
 * - "accepted": accepted countries (alpha-2 or alpha-3 codes, all by default);
 * - "on_invalid": "error" (default), "null" or "pass".
 *
 * The data follows the ISO standard through symfony/intl. Null and empty values are returned as null.
 */
final class CountryTransformer extends AbstractIntlTransformer
{
    public const NAME = 'country';

    private NameIndex $names;

    public function __construct()
    {
        $this->names = new NameIndex(static fn (string $locale): array => Countries::getNames($locale));
    }

    public function name(): string
    {
        return self::NAME;
    }

    public function optionsSchema(): OptionsSchema
    {
        return new OptionsSchema(...self::commonOptions(['alpha2', 'alpha3', 'name']));
    }

    protected function resolve(string $value, array $options): ?string
    {
        $upper = strtoupper(trim($value));

        if (2 === \strlen($upper) && Countries::exists($upper)) {
            return $upper;
        }

        if (3 === \strlen($upper) && Countries::alpha3CodeExists($upper)) {
            return Countries::getAlpha2Code($upper);
        }

        return $this->names->find($value, self::locales($options));
    }

    protected function output(string $code, array $options): string
    {
        return match (self::stringOption($options, 'output')) {
            'alpha3' => Countries::getAlpha3Code($code),
            'name' => Countries::getName($code, self::stringOption($options, 'output_locale')),
            default => $code,
        };
    }

    protected function expected(): string
    {
        return 'a country';
    }
}
