<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl\Currency;

/**
 * Form of the normalized currency: ISO 4217 code ("EUR"), or name ("euro") or symbol ("€") in the output locale.
 */
enum CurrencyFormat: string
{
    case Code = 'code';
    case Name = 'name';
    case Symbol = 'symbol';
}
