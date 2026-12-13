<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl;

use Ang3\Component\Normalizer\Text\StringHelper;

/**
 * Codes by comparison key (case, accents, spacing, dashes and dots ignored), for a set of locales.
 *
 * A key shared by several codes is ambiguous: it is never resolved.
 *
 * @internal
 */
final class NameIndex
{
    /**
     * @var array<string, string|null>|null
     */
    private ?array $index = null;

    /**
     * @param \Closure(string): array<array-key, string> $names   names by code, for a locale
     * @param list<string>                               $locales
     */
    public function __construct(private readonly \Closure $names, private readonly array $locales)
    {
    }

    /**
     * @return string|null the code, or null when the name is unknown or ambiguous
     */
    public function find(string $name): ?string
    {
        return ($this->index ??= $this->build())[self::key($name)] ?? null;
    }

    /**
     * Comparison key: lower case, without accents, with spaces, dashes, apostrophes and dots collapsed.
     */
    public static function key(string $value): string
    {
        $value = StringHelper::removeAccents(StringHelper::normalizePunctuation(StringHelper::normalizeSpaces($value)));

        return StringHelper::lower(trim(preg_replace('/[\s\-\'.]+/u', ' ', $value) ?? $value));
    }

    /**
     * @return array<string, string|null>
     */
    private function build(): array
    {
        $index = [];

        foreach ($this->locales as $locale) {
            foreach (($this->names)($locale) as $code => $name) {
                $code = (string) $code;
                $key = self::key($name);

                if ('' !== $key) {
                    $index[$key] = \array_key_exists($key, $index) && $index[$key] !== $code ? null : $code;
                }
            }
        }

        return $index;
    }
}
