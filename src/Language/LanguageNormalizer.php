<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl\Language;

use Ang3\Component\Normalizer\Intl\AbstractIntlNormalizer;
use Ang3\Component\Normalizer\Intl\NameIndex;
use Ang3\Component\Normalizer\OnInvalid;
use Symfony\Component\Intl\Exception\MissingResourceException;
use Symfony\Component\Intl\Languages;

/**
 * Normalizes a language to its ISO 639 code, from a code ("fr", "fra"), an alias or its name in the given locales
 * ("français", "French"...), with the data of symfony/intl.
 *
 * Errors: "invalid_language", with the "unknown" or "not_accepted" reason.
 */
final class LanguageNormalizer extends AbstractIntlNormalizer
{
    private readonly NameIndex $names;

    /**
     * @param list<string>          $locales  locales of the names to recognize
     * @param array<string, string> $aliases  other names and their language
     * @param list<string>          $accepted accepted languages (all when empty)
     */
    public function __construct(
        private readonly LanguageFormat $format = LanguageFormat::Alpha2,
        private readonly string $outputLocale = 'en',
        array $locales = ['en', 'fr'],
        array $aliases = [],
        array $accepted = [],
        private readonly OnInvalid $onInvalid = OnInvalid::Error,
    ) {
        $this->names = new NameIndex(static fn (string $locale): array => Languages::getNames($locale), array_values(array_filter($locales, 'is_string')));
        $this->configure($locales, $aliases, $accepted, $outputLocale);
    }

    protected function resolve(string $value): ?string
    {
        $lower = strtolower(trim($value));

        if (1 === preg_match('/^[a-z]{2,3}$/', $lower)) {
            if (Languages::exists($lower)) {
                return $lower;
            }

            if (Languages::alpha3CodeExists($lower)) {
                try {
                    return Languages::getAlpha2Code($lower);
                } catch (MissingResourceException) {
                    // An alpha-3 code without alpha-2 code nor name ("tgl", "apc"): not a known language
                    return null;
                }
            }
        }

        return $this->names->find($value);
    }

    protected function format(string $code): string
    {
        return match ($this->format) {
            LanguageFormat::Alpha2 => $code,
            LanguageFormat::Alpha3 => self::alpha3($code),
            LanguageFormat::Name => Languages::getName($code, $this->outputLocale),
        };
    }

    /**
     * The alpha-3 code, or the code itself for the languages without alpha-3 code ("tl", "sh", "tw").
     */
    private static function alpha3(string $code): string
    {
        if (3 === \strlen($code)) {
            return $code;
        }

        try {
            return Languages::getAlpha3Code($code);
        } catch (MissingResourceException) {
            return $code;
        }
    }

    protected function expected(): string
    {
        return 'a language';
    }

    protected function errorCode(): string
    {
        return 'invalid_language';
    }

    protected function onInvalid(): OnInvalid
    {
        return $this->onInvalid;
    }
}
