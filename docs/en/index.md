# Intl transformers

> 🇫🇷 [Version française](../fr/index.md)

Three transformers normalizing values to ISO codes, with the data of symfony/intl (updated with the ISO standards). The
comparison of the names ignores the case, the accents, the spacing and the dashes. A name or a symbol shared by several
codes is ambiguous and never resolved silently.

## Common options

| Option          | Type         | Default        | Description                                                              |
|-----------------|--------------|----------------|--------------------------------------------------------------------------|
| `output`        | string       | (see below)    | Form of the result.                                                      |
| `output_locale` | string       | `en`           | Locale of the `name` (and `symbol`) outputs.                             |
| `locales`       | list<string> | `["en", "fr"]` | Locales of the names to recognize.                                       |
| `aliases`       | map          | `{}`           | Other names and their code, e.g. `{"Métropole": "FR"}`.                  |
| `accepted`      | list<string> | `[]`           | Accepted codes (all by default).                                         |
| `on_invalid`    | string       | `error`        | Unknown or not accepted value: `error`, `null` or `pass` (unchanged).    |

Errors: `invalid_field_value`, with the `transformer`, `expected` and `reason` (`unknown` or `not_accepted`) parameters.
Null and empty values are returned as null.

## country

ISO 3166-1, from an alpha-2 code (`fr`), an alpha-3 code (`FRA`), an alias or a name (`Allemagne`, `Germany`).

| `output` | Result                                  |
|----------|-----------------------------------------|
| `alpha2` | `DE` (default)                          |
| `alpha3` | `DEU`                                   |
| `name`   | `Allemagne` (with `output_locale: fr`)  |

## currency

ISO 4217, from a code (`eur`), a symbol (`€`, `$US`, `F CFA`), an alias or a name (`euro`, `euros`).

| Option    | Type | Default                                   | Description                                       |
|-----------|------|-------------------------------------------|---------------------------------------------------|
| `symbols` | map  | `{"$": "USD", "£": "GBP", "¥": "JPY"}`    | Currency of the symbols shared by several ones.   |

| `output` | Result          |
|----------|-----------------|
| `code`   | `EUR` (default) |
| `name`   | `euro`          |
| `symbol` | `€`             |

## language

ISO 639, from a code (`fr`, `fra`), an alias or a name (`Français`, `German`).

| `output` | Result                                                       |
|----------|--------------------------------------------------------------|
| `alpha2` | `fr` (default; the alpha-3 code when there is no alpha-2 one) |
| `alpha3` | `fra`                                                        |
| `name`   | `français` (with `output_locale: fr`)                        |
