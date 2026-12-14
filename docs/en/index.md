# Intl normalizers

> 🇫🇷 [Version française](../fr/index.md)

Three normalizers of values to ISO codes, with the data of symfony/intl (updated with the ISO standards). The comparison
of the names ignores the case, the accents, the spacing, the dashes and the dots. A name or a symbol shared by several
codes is ambiguous and never resolved silently.

## Common parameters

| Parameter       | Type                    | Default        | Description                                                      |
|-----------------|-------------------------|----------------|------------------------------------------------------------------|
| `$format`       | enum                    | (see below)    | Form of the result.                                              |
| `$outputLocale` | `string`                | `'en'`         | Locale of the names and symbols returned.                        |
| `$locales`      | `list<string>`          | `['en', 'fr']` | Locales of the names to recognize.                               |
| `$aliases`      | `array<string, string>` | `[]`           | Other names and their code (or name), e.g. `['Métropole' => 'FR']`. |
| `$accepted`     | `list<string>`          | `[]`           | Accepted codes or names (all when empty).                        |
| `$onInvalid`    | `OnInvalid`             | `Error`        | Unknown or not accepted value: `Error`, `Null` or `Pass`.        |

The locales, the aliases and the accepted values are checked by the constructor (`InvalidParameterException`), and
resolved once. Errors: `invalid_country`, `invalid_currency` or `invalid_language`, with the `unknown`, `not_accepted`
or `ambiguous` (currency symbol shared by several currencies) reason. Null and empty values are returned as null.

## CountryNormalizer

ISO 3166-1, from an alpha-2 code (`fr`), an alpha-3 code (`FRA`), an alias or a name (`Allemagne`, `Germany`).

| `$format` (`CountryFormat`) | Result                                 |
|-----------------------------|----------------------------------------|
| `Alpha2` (`alpha2`)         | `DE` (default)                         |
| `Alpha3` (`alpha3`)         | `DEU`                                  |
| `Name` (`name`)             | `Allemagne` (with `outputLocale: 'fr'`) |

## CurrencyNormalizer

ISO 4217, from a code (`eur`), a symbol (`€`, `$US`, `F CFA`), an alias or a name (`euro`, `euros`).

| Parameter  | Type                    | Default                                  | Description                                     |
|------------|-------------------------|------------------------------------------|-------------------------------------------------|
| `$symbols` | `array<string, string>` | `[]` | Currency of the symbols shared by several ones (`$`, `£`, `¥`), invalid without it (`ambiguous` reason); `CurrencyNormalizer::AMBIGUOUS_SYMBOLS` gives their most common reading (USD, GBP, JPY). |

| `$format` (`CurrencyFormat`) | Result          |
|------------------------------|-----------------|
| `Code` (`code`)              | `EUR` (default) |
| `Name` (`name`)              | `euro`          |
| `Symbol` (`symbol`)          | `€`             |

## LanguageNormalizer

ISO 639, from a code (`fr`, `fra`), an alias or a name (`Français`, `German`).

| `$format` (`LanguageFormat`) | Result                                                         |
|------------------------------|----------------------------------------------------------------|
| `Alpha2` (`alpha2`)          | `fr` (default; the alpha-3 code when there is no alpha-2 one)  |
| `Alpha3` (`alpha3`)          | `fra` (the alpha-2 code when there is no alpha-3 one: `tl`)    |
| `Name` (`name`)              | `français` (with `outputLocale: 'fr'`)                         |
