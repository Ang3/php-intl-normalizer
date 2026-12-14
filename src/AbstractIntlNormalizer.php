<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl;

use Ang3\Component\Normalizer\AbstractNormalizer;
use Ang3\Component\Normalizer\Exception\InvalidParameterException;
use Ang3\Component\Normalizer\OnInvalid;
use Ang3\Component\Normalizer\Text\StringHelper;
use Symfony\Component\Intl\Locales;

/**
 * Base of the intl normalizers: resolution of a code from a code, an alias or a name, then formatting.
 *
 * The aliases and the accepted codes are resolved once, by the constructor.
 */
abstract class AbstractIntlNormalizer extends AbstractNormalizer
{
    /**
     * Codes of the aliases, by comparison key.
     *
     * @var array<string, string>
     */
    private array $aliasCodes = [];

    /**
     * @var array<string, true>
     */
    private array $acceptedCodes = [];

    /**
     * @param list<string>          $locales  locales of the names to recognize
     * @param array<string, string> $aliases  other names and their code
     * @param list<string>          $accepted accepted codes (all when empty)
     *
     * @throws InvalidParameterException
     */
    protected function configure(array $locales, array $aliases, array $accepted, string $outputLocale): void
    {
        self::assertStringList('locales', $locales);
        self::assertStringMap('aliases', $aliases);
        self::assertStringList('accepted', $accepted);
        self::assertLocale('outputLocale', $outputLocale);

        foreach ($locales as $index => $locale) {
            self::assertLocale('locales', $locale, sprintf('locales[%d]', $index));
        }

        foreach ($aliases as $alias => $code) {
            $key = NameIndex::key((string) $alias);
            self::check('' !== $key, 'aliases', 'An alias cannot be made of punctuation only.', sprintf('aliases.%s', $alias));
            $this->aliasCodes[$key] = $this->resolve($code)
                ?? throw new InvalidParameterException('aliases', sprintf('"%s" is not %s.', $code, $this->expected()), sprintf('aliases.%s', $alias));
        }

        foreach ($accepted as $index => $code) {
            $this->acceptedCodes[$this->resolve($code) ?? throw new InvalidParameterException('accepted', sprintf('"%s" is not %s.', $code, $this->expected()), sprintf('accepted[%d]', $index))] = true;
        }
    }

    /**
     * @return string|null the canonical code, null when the value is not recognized
     */
    abstract protected function resolve(string $value): ?string;

    /**
     * Reason of a value which is not resolved: "unknown", unless the normalizer tells it apart.
     */
    protected function unresolvedReason(string $value): string
    {
        return 'unknown';
    }

    abstract protected function format(string $code): string;

    /**
     * What the normalizer expects, for the messages (e.g. "a country").
     */
    abstract protected function expected(): string;

    /**
     * Stable code of the errors (e.g. "invalid_country").
     */
    abstract protected function errorCode(): string;

    abstract protected function onInvalid(): OnInvalid;

    public function normalize(mixed $value): mixed
    {
        if (null === $value) {
            return null;
        }

        $string = trim(StringHelper::normalizeSpaces($this->stringify($value)));

        if ('' === $string) {
            return null;
        }

        $code = $this->aliasCodes[NameIndex::key($string)] ?? $this->resolve($string);
        $reason = match (true) {
            null === $code => $this->unresolvedReason($string),
            [] !== $this->acceptedCodes && !isset($this->acceptedCodes[$code]) => 'not_accepted',
            default => null,
        };

        if (null === $reason && null !== $code) {
            return $this->format($code);
        }

        return match ($this->onInvalid()) {
            OnInvalid::Null => null,
            OnInvalid::Pass => $string,
            OnInvalid::Error => throw $this->invalid($value, $this->errorCode(), sprintf('The value is not %s, or is not accepted.', $this->expected()), ['expected' => $this->expected(), 'reason' => $reason, 'code' => $code]),
        };
    }

    /**
     * @throws InvalidParameterException
     */
    private static function assertLocale(string $parameter, string $locale, ?string $path = null): void
    {
        self::check(Locales::exists(str_replace('-', '_', $locale)), $parameter, sprintf('The locale "%s" is unknown.', $locale), $path);
    }
}
