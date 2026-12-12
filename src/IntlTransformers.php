<?php

/*
 * This file is part of package ang3/php-etl-intl-transformer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\ETL\Bridge\Intl;

use Ang3\Component\ETL\Contract\FieldTransformerInterface;

/**
 * Entry point to the transformers of the bridge, e.g. to register them all on a pipeline builder.
 */
final class IntlTransformers
{
    /**
     * @return list<FieldTransformerInterface>
     */
    public static function all(): array
    {
        return [new CountryTransformer(), new CurrencyTransformer(), new LanguageTransformer()];
    }
}
