<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl\Country;

/**
 * Form of the normalized country: ISO 3166-1 alpha-2 ("DE") or alpha-3 ("DEU") code, or name in the output locale.
 */
enum CountryFormat: string
{
    case Alpha2 = 'alpha2';
    case Alpha3 = 'alpha3';
    case Name = 'name';
}
