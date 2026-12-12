# Transformers intl

> 🇬🇧 [English version](../en/index.md)

Trois transformers qui normalisent des valeurs en codes ISO, avec les données de symfony/intl (mises à jour avec les
normes ISO). La comparaison des noms ignore la casse, les accents, les espaces et les tirets. Un nom ou un symbole
partagé par plusieurs codes est ambigu et n'est jamais tranché en silence.

## Options communes

| Option          | Type         | Défaut         | Description                                                                    |
|-----------------|--------------|----------------|--------------------------------------------------------------------------------|
| `output`        | string       | (voir plus bas) | Forme du résultat.                                                            |
| `output_locale` | string       | `en`           | Langue des sorties `name` (et `symbol`).                                       |
| `locales`       | list<string> | `["en", "fr"]` | Langues des noms à reconnaître.                                                |
| `aliases`       | map          | `{}`           | Autres noms et leur code, par exemple `{"Métropole": "FR"}`.                   |
| `accepted`      | list<string> | `[]`           | Codes acceptés (tous par défaut).                                              |
| `on_invalid`    | string       | `error`        | Valeur inconnue ou non acceptée : `error`, `null` ou `pass` (inchangée).       |

Erreurs : `invalid_field_value`, avec les paramètres `transformer`, `expected` et `reason` (`unknown` ou `not_accepted`).
Une valeur nulle ou vide donne null.

## country

ISO 3166-1, à partir d'un code alpha-2 (`fr`), d'un code alpha-3 (`FRA`), d'un alias ou d'un nom (`Allemagne`, `Germany`).

| `output` | Résultat                                   |
|----------|--------------------------------------------|
| `alpha2` | `DE` (par défaut)                          |
| `alpha3` | `DEU`                                      |
| `name`   | `Allemagne` (avec `output_locale: fr`)     |

## currency

ISO 4217, à partir d'un code (`eur`), d'un symbole (`€`, `$US`, `F CFA`), d'un alias ou d'un nom (`euro`, `euros`).

| Option    | Type | Défaut                                    | Description                                              |
|-----------|------|-------------------------------------------|----------------------------------------------------------|
| `symbols` | map  | `{"$": "USD", "£": "GBP", "¥": "JPY"}`    | Devise des symboles partagés par plusieurs devises.      |

| `output` | Résultat              |
|----------|-----------------------|
| `code`   | `EUR` (par défaut)    |
| `name`   | `euro`                |
| `symbol` | `€`                   |

## language

ISO 639, à partir d'un code (`fr`, `fra`), d'un alias ou d'un nom (`Français`, `German`).

| `output` | Résultat                                                              |
|----------|-----------------------------------------------------------------------|
| `alpha2` | `fr` (par défaut ; le code alpha-3 quand il n'existe pas d'alpha-2)   |
| `alpha3` | `fra`                                                                 |
| `name`   | `français` (avec `output_locale: fr`)                                 |
