<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl\Tests;

use Ang3\Component\Normalizer\Exception\InvalidParameterException;
use Ang3\Component\Normalizer\Exception\NormalizationException;
use Ang3\Component\Normalizer\Intl\Country\CountryFormat;
use Ang3\Component\Normalizer\Intl\Country\CountryNormalizer;
use Ang3\Component\Normalizer\Intl\Currency\CurrencyFormat;
use Ang3\Component\Normalizer\Intl\Currency\CurrencyNormalizer;
use Ang3\Component\Normalizer\Intl\Language\LanguageFormat;
use Ang3\Component\Normalizer\Intl\Language\LanguageNormalizer;
use Ang3\Component\Normalizer\NormalizerInterface;
use Ang3\Component\Normalizer\OnInvalid;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class IntlNormalizersTest extends TestCase
{
    /**
     * @return iterable<string, array{\Closure(): NormalizerInterface, mixed, mixed}>
     */
    public static function provideValues(): iterable
    {
        $country = static fn (): CountryNormalizer => new CountryNormalizer();
        yield 'country alpha-2' => [$country, ' fr ', 'FR'];
        yield 'country alpha-3' => [$country, 'deu', 'DE'];
        yield 'country French name' => [$country, "  ALLEMAGNE\u{00A0}", 'DE'];
        yield 'country English name' => [$country, 'United Kingdom', 'GB'];
        yield 'country name with accents and dashes' => [$country, 'etats unis', 'US'];
        yield 'country overseas' => [$country, 'Guadeloupe', 'GP'];
        yield 'country blank' => [$country, "\u{200B}", null];
        yield 'country null' => [$country, null, null];
        yield 'country other locale' => [static fn (): CountryNormalizer => new CountryNormalizer(locales: ['de']), 'Deutschland', 'DE'];
        yield 'country to alpha-3' => [static fn (): CountryNormalizer => new CountryNormalizer(format: CountryFormat::Alpha3), 'France', 'FRA'];
        yield 'country to name' => [static fn (): CountryNormalizer => new CountryNormalizer(format: CountryFormat::Name, outputLocale: 'fr'), 'DE', 'Allemagne'];
        yield 'country alias' => [static fn (): CountryNormalizer => new CountryNormalizer(aliases: ['Métropole' => 'FR']), 'metropole', 'FR'];
        yield 'country alias given by name' => [static fn (): CountryNormalizer => new CountryNormalizer(aliases: ['Hexagone' => 'France']), 'hexagone', 'FR'];
        yield 'country accepted by name' => [static fn (): CountryNormalizer => new CountryNormalizer(accepted: ['BE', 'France']), 'Belgique', 'BE'];
        yield 'country not accepted to null' => [static fn (): CountryNormalizer => new CountryNormalizer(accepted: ['FR'], onInvalid: OnInvalid::Null), 'DE', null];
        yield 'country unknown passed' => [static fn (): CountryNormalizer => new CountryNormalizer(onInvalid: OnInvalid::Pass), ' Atlantis ', 'Atlantis'];

        $currency = static fn (): CurrencyNormalizer => new CurrencyNormalizer();
        yield 'currency code' => [$currency, 'eur', 'EUR'];
        yield 'currency symbol' => [$currency, ' € ', 'EUR'];
        yield 'currency French symbol' => [$currency, '$US', 'USD'];
        yield 'currency CFA franc' => [$currency, 'F CFA', 'XOF'];
        yield 'currency ambiguous symbol with the common readings' => [static fn (): CurrencyNormalizer => new CurrencyNormalizer(symbols: CurrencyNormalizer::AMBIGUOUS_SYMBOLS), '$', 'USD'];
        yield 'currency unambiguous dollar symbol' => [$currency, 'CA$', 'CAD'];
        yield 'currency name' => [$currency, 'Euro', 'EUR'];
        yield 'currency plural name' => [$currency, 'euros', 'EUR'];
        yield 'currency custom preference' => [static fn (): CurrencyNormalizer => new CurrencyNormalizer(symbols: ['$' => 'cad']), '$', 'CAD'];
        yield 'currency to name' => [static fn (): CurrencyNormalizer => new CurrencyNormalizer(format: CurrencyFormat::Name, outputLocale: 'fr'), 'EUR', 'euro'];
        yield 'currency to symbol' => [static fn (): CurrencyNormalizer => new CurrencyNormalizer(format: CurrencyFormat::Symbol), 'EUR', '€'];

        $language = static fn (): LanguageNormalizer => new LanguageNormalizer();
        yield 'language code' => [$language, 'FR', 'fr'];
        yield 'language alpha-3' => [$language, 'fra', 'fr'];
        yield 'language name' => [$language, 'Français', 'fr'];
        yield 'language English name' => [$language, 'german', 'de'];
        yield 'language to alpha-3' => [static fn (): LanguageNormalizer => new LanguageNormalizer(format: LanguageFormat::Alpha3), 'français', 'fra'];
        yield 'language to name' => [static fn (): LanguageNormalizer => new LanguageNormalizer(format: LanguageFormat::Name, outputLocale: 'fr'), 'es', 'espagnol'];
        yield 'language without alpha-3 code' => [static fn (): LanguageNormalizer => new LanguageNormalizer(format: LanguageFormat::Alpha3), 'Tagalog', 'tl'];
        yield 'alpha-3 code without name' => [static fn (): LanguageNormalizer => new LanguageNormalizer(format: LanguageFormat::Name, onInvalid: OnInvalid::Null), 'apc', null];
    }

    /**
     * @param \Closure(): NormalizerInterface $normalizer
     */
    #[DataProvider('provideValues')]
    public function testValues(\Closure $normalizer, mixed $value, mixed $expected): void
    {
        self::assertSame($expected, $normalizer()->normalize($value));
    }

    /**
     * @return iterable<string, array{NormalizerInterface, mixed, string, string}>
     */
    public static function provideErrors(): iterable
    {
        yield 'unknown country' => [new CountryNormalizer(), 'Atlantis', 'invalid_country', 'unknown'];
        yield 'country not accepted' => [new CountryNormalizer(accepted: ['FR']), 'DE', 'invalid_country', 'not_accepted'];
        yield 'unknown currency' => [new CurrencyNormalizer(), 'peanuts', 'invalid_currency', 'unknown'];
        yield 'currency code not in ISO' => [new CurrencyNormalizer(), 'ABC', 'invalid_currency', 'unknown'];
        yield 'ambiguous dollar symbol' => [new CurrencyNormalizer(), '$', 'invalid_currency', 'ambiguous'];
        yield 'ambiguous yen or yuan symbol' => [new CurrencyNormalizer(), ' ¥ ', 'invalid_currency', 'ambiguous'];
        yield 'unknown language' => [new LanguageNormalizer(), 'klingon language', 'invalid_language', 'unknown'];
    }

    #[DataProvider('provideErrors')]
    public function testErrors(NormalizerInterface $normalizer, mixed $value, string $code, string $reason): void
    {
        try {
            $normalizer->normalize($value);
            self::fail('The normalization was expected to fail.');
        } catch (NormalizationException $exception) {
            self::assertSame($code, $exception->errorCode());
            self::assertSame($normalizer::class, $exception->normalizer());
            self::assertSame($reason, $exception->reason());
        }
    }

    /**
     * @return iterable<string, array{\Closure(): NormalizerInterface, string}>
     */
    public static function provideInvalidParameters(): iterable
    {
        yield 'unknown locale' => [static fn (): CountryNormalizer => new CountryNormalizer(locales: ['en', 'xx']), 'locales[1]'];
        yield 'unknown output locale' => [static fn (): CountryNormalizer => new CountryNormalizer(outputLocale: 'not a locale'), 'outputLocale'];
        yield 'alias to an unknown country' => [static fn (): CountryNormalizer => new CountryNormalizer(aliases: ['Home' => 'Atlantis']), 'aliases.Home'];
        yield 'unknown accepted country' => [static fn (): CountryNormalizer => new CountryNormalizer(accepted: ['FR', 'XX']), 'accepted[1]'];
        yield 'symbol of an unknown currency' => [static fn (): CurrencyNormalizer => new CurrencyNormalizer(symbols: ['$' => 'XYZ']), 'symbols.$'];
        yield 'invalid currency locales' => [static fn (): CurrencyNormalizer => new CurrencyNormalizer(locales: ['en', 5]), 'locales[1]'];
        yield 'alias of punctuation only' => [static fn (): CountryNormalizer => new CountryNormalizer(aliases: ['-' => 'FR']), 'aliases.-'];
    }

    /**
     * @param \Closure(): NormalizerInterface $create
     */
    #[DataProvider('provideInvalidParameters')]
    public function testInvalidParameters(\Closure $create, string $path): void
    {
        try {
            $create();
            self::fail('The parameters were expected to be invalid.');
        } catch (InvalidParameterException $exception) {
            self::assertSame($path, $exception->path());
        }
    }
}
