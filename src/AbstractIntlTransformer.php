<?php

/*
 * This file is part of package ang3/php-etl-intl-transformer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\ETL\Bridge\Intl;

use Ang3\Component\ETL\Contract\ContextInterface;
use Ang3\Component\ETL\Contract\Enum\EtlErrorCode;
use Ang3\Component\ETL\Contract\FieldTransformerInterface;
use Ang3\Component\ETL\Metadata\FieldMetadata;
use Ang3\Component\ETL\Options\OptionDefinition;
use Ang3\Component\ETL\Options\OptionType;
use Ang3\Component\ETL\Text\StringHelper;
use Ang3\Component\ETL\Transformer\TransformerTrait;

/**
 * Base of the intl transformers: resolution of a code from a code, an alias or a name, then output in the expected form.
 */
abstract class AbstractIntlTransformer implements FieldTransformerInterface
{
    use TransformerTrait;

    /**
     * @param array<string, mixed> $options
     *
     * @return string|null the canonical code, null when the value is not recognized
     */
    abstract protected function resolve(string $value, array $options): ?string;

    /**
     * @param array<string, mixed> $options
     */
    abstract protected function output(string $code, array $options): string;

    /**
     * What the transformer expects, for the error messages (e.g. "a country").
     */
    abstract protected function expected(): string;

    public function transform(mixed $value, array $options, FieldMetadata $field, ContextInterface $context): mixed
    {
        if (null === $value) {
            return null;
        }

        $string = trim(StringHelper::normalizeSpaces($this->stringify($value, $field)));

        if ('' === $string) {
            return null;
        }

        $code = $this->resolveAlias($string, $options) ?? $this->resolve($string, $options);
        $accepted = array_map(static fn (string $item): string => strtoupper($item), self::stringListOption($options, 'accepted'));

        if (null === $code || ([] !== $accepted && !\in_array(strtoupper($code), $accepted, true))) {
            return match (self::stringOption($options, 'on_invalid')) {
                'null' => null,
                'pass' => $value,
                default => throw $this->invalid($field, $value, EtlErrorCode::InvalidFieldValue, sprintf('The value of field "%s" is not %s, or is not accepted.', $field->reference, $this->expected()), ['expected' => $this->expected(), 'reason' => null === $code ? 'unknown' : 'not_accepted']),
            };
        }

        return $this->output($code, $options);
    }

    /**
     * The options shared by the intl transformers.
     *
     * @param list<string> $outputs
     *
     * @return list<OptionDefinition>
     */
    protected static function commonOptions(array $outputs): array
    {
        $locale = static fn (mixed $value): ?string => \is_string($value) && 1 === preg_match('/^[a-z]{2,3}([_-][A-Za-z0-9]+)*$/', $value) ? null : 'Invalid locale.';

        return [
            new OptionDefinition('output', OptionType::String, default: $outputs[0], allowedValues: $outputs),
            new OptionDefinition('output_locale', OptionType::String, default: 'en', validator: $locale),
            new OptionDefinition('locales', OptionType::List, default: ['en', 'fr'], itemType: OptionType::String, validator: static function (mixed $value) use ($locale): ?string {
                foreach (\is_array($value) ? $value : [] as $item) {
                    if (null !== $locale($item)) {
                        return sprintf('Invalid locale "%s".', \is_string($item) ? $item : get_debug_type($item));
                    }
                }

                return null;
            }),
            new OptionDefinition('aliases', OptionType::Map, default: [], itemType: OptionType::String),
            new OptionDefinition('accepted', OptionType::List, default: [], itemType: OptionType::String),
            new OptionDefinition('on_invalid', OptionType::String, default: 'error', allowedValues: ['error', 'null', 'pass']),
        ];
    }

    /**
     * @param array<string, mixed> $options
     *
     * @return list<string>
     */
    protected static function locales(array $options): array
    {
        return self::stringListOption($options, 'locales');
    }

    /**
     * @param array<string, mixed> $options
     */
    private function resolveAlias(string $value, array $options): ?string
    {
        $key = NameIndex::key($value);

        foreach (self::mapOption($options, 'aliases') as $alias => $code) {
            if (\is_string($code) && NameIndex::key((string) $alias) === $key) {
                return $this->resolve($code, $options);
            }
        }

        return null;
    }
}
