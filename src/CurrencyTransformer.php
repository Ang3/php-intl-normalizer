<?php

/*
 * This file is part of package ang3/php-etl-intl-transformer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\ETL\Bridge\Intl;

use Ang3\Component\ETL\Options\OptionDefinition;
use Ang3\Component\ETL\Options\OptionsSchema;
use Ang3\Component\ETL\Options\OptionType;
use Symfony\Component\Intl\Currencies;

/**
 * Normalizes a currency to its ISO 4217 code, from a code ("eur"), a symbol ("€", "$US", "F CFA"), an alias or its name in
 * the configured locales ("euro", "euros", "dollar des États-Unis"...).
 *
 * Symbols shared by several currencies ("$", "£"...) are ambiguous and never resolved silently: "symbols" gives the
 * currency of such symbols (by default "$" is USD, "£" GBP and "¥" JPY).
 *
 * - "output": "code" (default), "name" or "symbol" (in "output_locale");
 * - "locales", "aliases", "accepted" and "on_invalid": like the country transformer.
 *
 * The data follows the ISO standard through symfony/intl. Null and empty values are returned as null.
 */
final class CurrencyTransformer extends AbstractIntlTransformer
{
    public const NAME = 'currency';

    public const SYMBOLS = ['$' => 'USD', '£' => 'GBP', '¥' => 'JPY'];

    private NameIndex $names;
    private NameIndex $symbols;

    public function __construct()
    {
        $this->names = new NameIndex(static fn (string $locale): array => Currencies::getNames($locale));
        $this->symbols = new NameIndex(static function (string $locale): array {
            /** @var array<string, string> $symbols */
            $symbols = [];

            foreach (Currencies::getCurrencyCodes() as $code) {
                $symbol = Currencies::getSymbol($code, $locale);

                if ($symbol !== $code) {
                    $symbols[(string) $code] = $symbol;
                }
            }

            return $symbols;
        });
    }

    public function name(): string
    {
        return self::NAME;
    }

    public function optionsSchema(): OptionsSchema
    {
        return new OptionsSchema(
            ...self::commonOptions(['code', 'name', 'symbol']),
            ...[new OptionDefinition('symbols', OptionType::Map, default: self::SYMBOLS, itemType: OptionType::String)],
        );
    }

    protected function resolve(string $value, array $options): ?string
    {
        $upper = strtoupper(trim($value));

        if (1 === preg_match('/^[A-Z]{3}$/', $upper) && Currencies::exists($upper)) {
            return $upper;
        }

        $key = NameIndex::key($value);

        foreach (self::mapOption($options, 'symbols') as $symbol => $code) {
            if (\is_string($code) && NameIndex::key((string) $symbol) === $key && Currencies::exists(strtoupper($code))) {
                return strtoupper($code);
            }
        }

        $locales = self::locales($options);

        // Names, then plural names ("euros"), then symbols
        return $this->names->find($value, $locales)
            ?? (str_ends_with($key, 's') ? $this->names->find(substr($key, 0, -1), $locales) : null)
            ?? $this->symbols->find($value, $locales);
    }

    protected function output(string $code, array $options): string
    {
        $locale = self::stringOption($options, 'output_locale');

        return match (self::stringOption($options, 'output')) {
            'name' => Currencies::getName($code, $locale),
            'symbol' => Currencies::getSymbol($code, $locale),
            default => $code,
        };
    }

    protected function expected(): string
    {
        return 'a currency';
    }
}
