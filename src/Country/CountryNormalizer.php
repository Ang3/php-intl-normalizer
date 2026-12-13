<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl\Country;

use Ang3\Component\Normalizer\Intl\AbstractIntlNormalizer;
use Ang3\Component\Normalizer\Intl\NameIndex;
use Ang3\Component\Normalizer\OnInvalid;
use Symfony\Component\Intl\Countries;

/**
 * Normalizes a country to its ISO 3166-1 code, from an alpha-2 code ("fr"), an alpha-3 code ("FRA"), an alias or its name
 * in the given locales ("Allemagne", "Germany"...), with the data of symfony/intl.
 *
 * Errors: "invalid_country", with the "unknown" or "not_accepted" reason.
 */
final class CountryNormalizer extends AbstractIntlNormalizer
{
    private readonly NameIndex $names;

    /**
     * @param list<string>          $locales  locales of the names to recognize
     * @param array<string, string> $aliases  other names and their country, e.g. {"Métropole": "FR"}
     * @param list<string>          $accepted accepted countries (all when empty)
     */
    public function __construct(
        private readonly CountryFormat $format = CountryFormat::Alpha2,
        private readonly string $outputLocale = 'en',
        array $locales = ['en', 'fr'],
        array $aliases = [],
        array $accepted = [],
        private readonly OnInvalid $onInvalid = OnInvalid::Error,
    ) {
        $this->names = new NameIndex(static fn (string $locale): array => Countries::getNames($locale), array_values(array_filter($locales, 'is_string')));
        $this->configure($locales, $aliases, $accepted, $outputLocale);
    }

    protected function resolve(string $value): ?string
    {
        $upper = strtoupper(trim($value));

        return match (true) {
            2 === \strlen($upper) && Countries::exists($upper) => $upper,
            3 === \strlen($upper) && Countries::alpha3CodeExists($upper) => Countries::getAlpha2Code($upper),
            default => $this->names->find($value),
        };
    }

    protected function format(string $code): string
    {
        return match ($this->format) {
            CountryFormat::Alpha2 => $code,
            CountryFormat::Alpha3 => Countries::getAlpha3Code($code),
            CountryFormat::Name => Countries::getName($code, $this->outputLocale),
        };
    }

    protected function expected(): string
    {
        return 'a country';
    }

    protected function errorCode(): string
    {
        return 'invalid_country';
    }

    protected function onInvalid(): OnInvalid
    {
        return $this->onInvalid;
    }
}
