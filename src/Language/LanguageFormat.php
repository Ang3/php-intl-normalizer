<?php

/*
 * This file is part of package ang3/php-intl-normalizer
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Ang3\Component\Normalizer\Intl\Language;

/**
 * Form of the normalized language: ISO 639 alpha-2 code ("fr", the alpha-3 code for the languages without alpha-2 code),
 * alpha-3 code ("fra", the alpha-2 code for the languages without alpha-3 code), or name in the output locale.
 */
enum LanguageFormat: string
{
    case Alpha2 = 'alpha2';
    case Alpha3 = 'alpha3';
    case Name = 'name';
}
