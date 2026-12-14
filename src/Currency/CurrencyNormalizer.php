<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl\Currency;

use Ang3\Component\Normalizer\Intl\AbstractIntlNormalizer;
use Ang3\Component\Normalizer\Intl\NameIndex;
use Ang3\Component\Normalizer\OnInvalid;
use Symfony\Component\Intl\Currencies;

/**
 * Normalizes a currency to its ISO 4217 code, from a code ("eur"), a symbol ("€", "$US", "F CFA"), an alias or its name in
 * the given locales ("euro", "euros", "dollar des États-Unis"...), with the data of symfony/intl.
 *
 * A symbol shared by several currencies ("$": dollars of the United States, Canada, Australia, Mexico...; "£"; "¥":
 * yen and yuan) is ambiguous, and invalid by default: $symbols gives the currency of the symbols of a source
 * (e.g. ['$' => 'CAD']), self::SYMBOLS their most common reading ("$" USD, "£" GBP, "¥" JPY).
 *
 * Errors: "invalid_currency", with the "unknown", "ambiguous" or "not_accepted" reason.
 */
final class CurrencyNormalizer extends AbstractIntlNormalizer
{
    /**
     * The most common reading of the ambiguous symbols, to give as $symbols when it suits the source.
     */
    public const SYMBOLS = ['$' => 'USD', '£' => 'GBP', '¥' => 'JPY'];

    /**
     * Symbols shared by several currencies, without currency unless $symbols gives one.
     */
    public const AMBIGUOUS_SYMBOLS = ['$', '£', '¥'];

    private readonly NameIndex $names;
    private readonly NameIndex $symbolIndex;

    /**
     * Currencies of the preferred symbols, by comparison key.
     *
     * @var array<string, string>
     */
    private array $preferredSymbols = [];

    /**
     * @param list<string>          $locales  locales of the names and symbols to recognize
     * @param array<string, string> $aliases  other names and their currency
     * @param list<string>          $accepted accepted currencies (all when empty)
     * @param array<string, string> $symbols  currency of the symbols shared by several currencies (none by default)
     */
    public function __construct(
        private readonly CurrencyFormat $format = CurrencyFormat::Code,
        private readonly string $outputLocale = 'en',
        array $locales = ['en', 'fr'],
        array $aliases = [],
        array $accepted = [],
        array $symbols = [],
        private readonly OnInvalid $onInvalid = OnInvalid::Error,
    ) {
        $indexLocales = array_values(array_filter($locales, 'is_string'));
        $this->names = new NameIndex(static fn (string $locale): array => Currencies::getNames($locale), $indexLocales);
        $this->symbolIndex = new NameIndex(static function (string $locale): array {
            $symbols = [];

            foreach (Currencies::getCurrencyCodes() as $code) {
                $symbol = Currencies::getSymbol($code, $locale);

                if ($symbol !== $code) {
                    $symbols[$code] = $symbol;
                }
            }

            return $symbols;
        }, $indexLocales);

        self::assertStringMap('symbols', $symbols);

        foreach ($symbols as $symbol => $code) {
            $code = strtoupper($code);
            self::check(Currencies::exists($code), 'symbols', sprintf('The currency "%s" is unknown.', $code), sprintf('symbols.%s', $symbol));
            $key = NameIndex::key((string) $symbol);
            self::check('' !== $key, 'symbols', 'A symbol cannot be made of punctuation only.', sprintf('symbols.%s', $symbol));
            $this->preferredSymbols[$key] = $code;
        }

        $this->configure($locales, $aliases, $accepted, $outputLocale);
    }

    protected function resolve(string $value): ?string
    {
        $upper = strtoupper(trim($value));

        if (1 === preg_match('/^[A-Z]{3}$/', $upper) && Currencies::exists($upper)) {
            return $upper;
        }

        $key = NameIndex::key($value);

        // Preferred symbols, names, plural names ("euros"), then symbols; an ambiguous symbol needs a preference
        if (isset($this->preferredSymbols[$key])) {
            return $this->preferredSymbols[$key];
        }

        if (self::isAmbiguous($value)) {
            return null;
        }

        return $this->names->find($value)
            ?? (str_ends_with($key, 's') ? $this->names->find(substr($key, 0, -1)) : null)
            ?? $this->symbolIndex->find($value);
    }

    protected function unresolvedReason(string $value): string
    {
        return self::isAmbiguous($value) ? 'ambiguous' : 'unknown';
    }

    private static function isAmbiguous(string $value): bool
    {
        return \in_array(trim($value), self::AMBIGUOUS_SYMBOLS, true);
    }

    protected function format(string $code): string
    {
        return match ($this->format) {
            CurrencyFormat::Code => $code,
            CurrencyFormat::Name => Currencies::getName($code, $this->outputLocale),
            CurrencyFormat::Symbol => Currencies::getSymbol($code, $this->outputLocale),
        };
    }

    protected function expected(): string
    {
        return 'a currency';
    }

    protected function errorCode(): string
    {
        return 'invalid_currency';
    }

    protected function onInvalid(): OnInvalid
    {
        return $this->onInvalid;
    }
}
