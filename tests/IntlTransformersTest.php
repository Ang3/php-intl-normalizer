<?php

/*
 * This file is part of package ang3/php-etl-intl-transformer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\ETL\Bridge\Intl\Tests;

use Ang3\Component\ETL\Bridge\Intl\CountryTransformer;
use Ang3\Component\ETL\Bridge\Intl\CurrencyTransformer;
use Ang3\Component\ETL\Bridge\Intl\IntlTransformers;
use Ang3\Component\ETL\Bridge\Intl\LanguageTransformer;
use Ang3\Component\ETL\Context\DefaultContext;
use Ang3\Component\ETL\Contract\DatasetInterface;
use Ang3\Component\ETL\Contract\Enum\EtlErrorCode;
use Ang3\Component\ETL\Contract\FieldTransformerInterface;
use Ang3\Component\ETL\Dataset\Dataset;
use Ang3\Component\ETL\Exception\EtlException;
use Ang3\Component\ETL\Exception\InvalidConfigurationException;
use Ang3\Component\ETL\Metadata\ComponentMetadata;
use Ang3\Component\ETL\Metadata\FieldMetadata;
use Ang3\Component\ETL\Metadata\FieldSourceMetadata;
use Ang3\Component\ETL\Metadata\RowMetadata;
use Ang3\Component\ETL\Pipeline\PipelineBuilder;
use Ang3\Component\ETL\Result\ProcessedRow;
use Ang3\Component\ETL\Writer\CallbackWriter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class IntlTransformersTest extends TestCase
{
    /**
     * @return iterable<string, array{FieldTransformerInterface, mixed, array<string, mixed>, mixed}>
     */
    public static function provideValues(): iterable
    {
        yield 'country alpha-2' => [new CountryTransformer(), ' fr ', [], 'FR'];
        yield 'country alpha-3' => [new CountryTransformer(), 'deu', [], 'DE'];
        yield 'country French name' => [new CountryTransformer(), "  ALLEMAGNE\u{00A0}", [], 'DE'];
        yield 'country English name' => [new CountryTransformer(), 'United Kingdom', [], 'GB'];
        yield 'country name with accents and dashes' => [new CountryTransformer(), 'etats unis', [], 'US'];
        yield 'country other locale' => [new CountryTransformer(), 'Deutschland', ['locales' => ['de']], 'DE'];
        yield 'country to alpha-3' => [new CountryTransformer(), 'France', ['output' => 'alpha3'], 'FRA'];
        yield 'country to name' => [new CountryTransformer(), 'DE', ['output' => 'name', 'output_locale' => 'fr'], 'Allemagne'];
        yield 'country alias' => [new CountryTransformer(), 'Métropole', ['aliases' => ['metropole' => 'FR']], 'FR'];
        yield 'country not accepted' => [new CountryTransformer(), 'DE', ['accepted' => ['FR', 'BE'], 'on_invalid' => 'null'], null];
        yield 'country accepted by alpha-3' => [new CountryTransformer(), 'Belgique', ['accepted' => ['BE']], 'BE'];
        yield 'country blank' => [new CountryTransformer(), "\u{200B}", [], null];

        yield 'currency code' => [new CurrencyTransformer(), 'eur', [], 'EUR'];
        yield 'currency symbol' => [new CurrencyTransformer(), ' € ', [], 'EUR'];
        yield 'currency French symbol' => [new CurrencyTransformer(), '$US', [], 'USD'];
        yield 'currency CFA franc' => [new CurrencyTransformer(), 'F CFA', [], 'XOF'];
        yield 'currency ambiguous symbol with preference' => [new CurrencyTransformer(), '$', [], 'USD'];
        yield 'currency custom preference' => [new CurrencyTransformer(), '$', ['symbols' => ['$' => 'CAD']], 'CAD'];
        yield 'currency name' => [new CurrencyTransformer(), 'Euro', [], 'EUR'];
        yield 'currency plural name' => [new CurrencyTransformer(), 'euros', [], 'EUR'];
        yield 'currency to name' => [new CurrencyTransformer(), 'EUR', ['output' => 'name', 'output_locale' => 'fr'], 'euro'];
        yield 'currency to symbol' => [new CurrencyTransformer(), 'EUR', ['output' => 'symbol'], '€'];

        yield 'language code' => [new LanguageTransformer(), 'FR', [], 'fr'];
        yield 'language alpha-3' => [new LanguageTransformer(), 'fra', [], 'fr'];
        yield 'language name' => [new LanguageTransformer(), 'Français', [], 'fr'];
        yield 'language English name' => [new LanguageTransformer(), 'german', [], 'de'];
        yield 'language to alpha-3' => [new LanguageTransformer(), 'français', ['output' => 'alpha3'], 'fra'];
        yield 'language to name' => [new LanguageTransformer(), 'es', ['output' => 'name', 'output_locale' => 'fr'], 'espagnol'];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideValues')]
    public function testValues(FieldTransformerInterface $transformer, mixed $value, array $options, mixed $expected): void
    {
        self::assertSame($expected, $this->apply($transformer, $value, $options));
    }

    /**
     * @return iterable<string, array{FieldTransformerInterface, mixed, array<string, mixed>, string}>
     */
    public static function provideErrors(): iterable
    {
        yield 'unknown country' => [new CountryTransformer(), 'Atlantis', [], 'unknown'];
        yield 'country not accepted' => [new CountryTransformer(), 'DE', ['accepted' => ['FR']], 'not_accepted'];
        yield 'unknown currency' => [new CurrencyTransformer(), 'peanuts', [], 'unknown'];
        yield 'currency code not in ISO' => [new CurrencyTransformer(), 'ABC', [], 'unknown'];
        yield 'unknown language' => [new LanguageTransformer(), 'klingon language', [], 'unknown'];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideErrors')]
    public function testErrors(FieldTransformerInterface $transformer, mixed $value, array $options, string $reason): void
    {
        try {
            $this->apply($transformer, $value, $options);
            self::fail('The transformation was expected to fail.');
        } catch (EtlException $exception) {
            self::assertSame(EtlErrorCode::InvalidFieldValue, $exception->errorCode());
            self::assertSame($transformer->name(), $exception->errorParameters()['transformer']);
            self::assertSame($reason, $exception->errorParameters()['reason']);
        }
    }

    public function testValuesCanBePassedThrough(): void
    {
        self::assertSame('Atlantis', $this->apply(new CountryTransformer(), 'Atlantis', ['on_invalid' => 'pass']));
    }

    public function testInvalidLocalesAreConfigurationErrors(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        (new CountryTransformer())->optionsSchema()->resolve(['locales' => ['not a locale']]);
    }

    public function testInAPipeline(): void
    {
        $outputs = [];
        $builder = PipelineBuilder::create()->writer(new CallbackWriter(static function (ProcessedRow $row) use (&$outputs): void {
            $outputs[] = $row->output->all();
        }));

        foreach (IntlTransformers::all() as $transformer) {
            $builder->addTransformer($transformer);
        }

        $report = $builder->buildEngine()->process(Dataset::fromArrays([
            new FieldMetadata('country', new FieldSourceMetadata('Pays'), steps: [new ComponentMetadata('country')]),
            new FieldMetadata('currency', new FieldSourceMetadata('Devise'), steps: [new ComponentMetadata('currency')]),
        ], [['Pays' => 'Guadeloupe', 'Devise' => 'euros']]));

        self::assertFalse($report->hasFatalError());
        self::assertSame([['country' => 'GP', 'currency' => 'EUR']], $outputs);
    }

    /**
     * @param array<string, mixed> $options
     */
    private function apply(FieldTransformerInterface $transformer, mixed $value, array $options): mixed
    {
        $context = new DefaultContext($this->createStub(DatasetInterface::class), new RowMetadata(), new RowMetadata());

        return $transformer->transform($value, $transformer->optionsSchema()->resolve($options), new FieldMetadata('field'), $context);
    }
}
