<?php

/*
 * This file is part of package ang3/php-etl-intl-transformer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\ETL\Bridge\Intl;

use Ang3\Component\ETL\Text\StringHelper;

/**
 * Index of codes by normalized name (case, accents, spacing and dashes ignored), built once per set of locales.
 *
 * The memory used is bounded by the number of locales configured, never by the data.
 *
 * @internal
 */
final class NameIndex
{
    /**
     * Codes by normalized name, per set of locales; a name shared by several codes is ambiguous (null).
     *
     * @var array<string, array<string, string|null>>
     */
    private array $indexes = [];

    /**
     * @param \Closure(string): array<array-key, string> $names names by code, for a locale
     */
    public function __construct(private readonly \Closure $names)
    {
    }

    /**
     * @param list<string> $locales
     *
     * @return string|null the code, or null when the name is unknown or ambiguous
     */
    public function find(string $name, array $locales): ?string
    {
        $cacheKey = implode(',', $locales);
        $index = $this->indexes[$cacheKey] ??= $this->build($locales);

        return $index[self::key($name)] ?? null;
    }

    /**
     * Comparison key: lower case, without accents, with collapsed spaces, dashes and apostrophes.
     */
    public static function key(string $value): string
    {
        $value = StringHelper::removeAccents(StringHelper::normalizePunctuation(StringHelper::normalizeSpaces($value)));

        return StringHelper::lower(trim(preg_replace('/[\s\-\'.]+/u', ' ', $value) ?? $value));
    }

    /**
     * @param list<string> $locales
     *
     * @return array<string, string|null>
     */
    private function build(array $locales): array
    {
        $index = [];

        foreach ($locales as $locale) {
            foreach (($this->names)($locale) as $code => $name) {
                $code = (string) $code;
                $key = self::key($name);

                if ('' === $key) {
                    continue;
                }

                // The same name for two codes (in different locales) is ambiguous: never resolved silently
                $index[$key] = \array_key_exists($key, $index) && $index[$key] !== $code ? null : $code;
            }
        }

        return $index;
    }
}
