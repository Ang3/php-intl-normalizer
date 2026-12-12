<?php

/*
 * This file is part of package ang3/php-etl-intl-transformer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\ETL\Bridge\Intl;

use Ang3\Component\ETL\Options\OptionsSchema;
use Symfony\Component\Intl\Languages;

/**
 * Normalizes a language to its ISO 639 code, from a code ("fr", "fra"), an alias or its name in the configured locales
 * ("français", "French"...).
 *
 * - "output": "alpha2" (default, the alpha-3 code for the languages without alpha-2 code), "alpha3" or "name" (in
 *   "output_locale");
 * - "locales", "aliases", "accepted" and "on_invalid": like the country transformer.
 *
 * Null and empty values are returned as null.
 */
final class LanguageTransformer extends AbstractIntlTransformer
{
    public const NAME = 'language';

    private NameIndex $names;

    public function __construct()
    {
        $this->names = new NameIndex(static fn (string $locale): array => Languages::getNames($locale));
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
        $lower = strtolower(trim($value));

        if (1 === preg_match('/^[a-z]{2,3}$/', $lower)) {
            if (Languages::exists($lower)) {
                return $lower;
            }

            if (Languages::alpha3CodeExists($lower)) {
                try {
                    return Languages::getAlpha2Code($lower);
                } catch (\Throwable) {
                    return $lower;
                }
            }
        }

        return $this->names->find($value, self::locales($options));
    }

    protected function output(string $code, array $options): string
    {
        return match (self::stringOption($options, 'output')) {
            'alpha3' => 3 === \strlen($code) ? $code : Languages::getAlpha3Code($code),
            'name' => Languages::getName($code, self::stringOption($options, 'output_locale')),
            default => $code,
        };
    }

    protected function expected(): string
    {
        return 'a language';
    }
}
