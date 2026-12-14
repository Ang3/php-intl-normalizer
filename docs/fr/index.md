# Normaliseurs intl

> 🇬🇧 [English version](../en/index.md)

Trois normaliseurs de valeurs en codes ISO, avec les données de symfony/intl (mises à jour avec les normes ISO). La
comparaison des noms ignore la casse, les accents, les espaces, les tirets et les points. Un nom ou un symbole partagé par
plusieurs codes est ambigu et n'est jamais tranché en silence.

## Paramètres communs

| Paramètre       | Type                    | Défaut         | Description                                                          |
|-----------------|-------------------------|----------------|----------------------------------------------------------------------|
| `$format`       | enum                    | (voir plus bas) | Forme du résultat.                                                  |
| `$outputLocale` | `string`                | `'en'`         | Langue des noms et symboles renvoyés.                                |
| `$locales`      | `list<string>`          | `['en', 'fr']` | Langues des noms à reconnaître.                                      |
| `$aliases`      | `array<string, string>` | `[]`           | Autres noms et leur code (ou nom), par exemple `['Métropole' => 'FR']`. |
| `$accepted`     | `list<string>`          | `[]`           | Codes ou noms acceptés (tous quand vide).                            |
| `$onInvalid`    | `OnInvalid`             | `Error`        | Valeur inconnue ou non acceptée : `Error`, `Null` ou `Pass`.         |

Les langues, les alias et les valeurs acceptées sont contrôlés par le constructeur (`InvalidParameterException`), et
résolus une seule fois. Erreurs : `invalid_country`, `invalid_currency` ou `invalid_language`, avec le motif `unknown`,
`not_accepted` ou `ambiguous` (symbole de devise partagé par plusieurs devises). Une valeur nulle ou vide donne null.

## CountryNormalizer

ISO 3166-1, à partir d'un code alpha-2 (`fr`), d'un code alpha-3 (`FRA`), d'un alias ou d'un nom (`Allemagne`, `Germany`).

| `$format` (`CountryFormat`) | Résultat                                  |
|-----------------------------|-------------------------------------------|
| `Alpha2` (`alpha2`)         | `DE` (par défaut)                         |
| `Alpha3` (`alpha3`)         | `DEU`                                     |
| `Name` (`name`)             | `Allemagne` (avec `outputLocale: 'fr'`)   |

## CurrencyNormalizer

ISO 4217, à partir d'un code (`eur`), d'un symbole (`€`, `$US`, `F CFA`), d'un alias ou d'un nom (`euro`, `euros`).

| Paramètre  | Type                    | Défaut                                   | Description                                              |
|------------|-------------------------|------------------------------------------|----------------------------------------------------------|
| `$symbols` | `array<string, string>` | `[]` | Devise des symboles partagés par plusieurs devises (`$`, `£`, `¥`), invalides sans elle (raison `ambiguous`) ; `CurrencyNormalizer::AMBIGUOUS_SYMBOLS` donne leur lecture la plus courante (USD, GBP, JPY). |

| `$format` (`CurrencyFormat`) | Résultat              |
|------------------------------|-----------------------|
| `Code` (`code`)              | `EUR` (par défaut)    |
| `Name` (`name`)              | `euro`                |
| `Symbol` (`symbol`)          | `€`                   |

## LanguageNormalizer

ISO 639, à partir d'un code (`fr`, `fra`), d'un alias ou d'un nom (`Français`, `German`).

| `$format` (`LanguageFormat`) | Résultat                                                              |
|------------------------------|-----------------------------------------------------------------------|
| `Alpha2` (`alpha2`)          | `fr` (par défaut ; le code alpha-3 quand il n'existe pas d'alpha-2)   |
| `Alpha3` (`alpha3`)          | `fra` (le code alpha-2 quand il n'existe pas d'alpha-3 : `tl`)        |
| `Name` (`name`)              | `français` (avec `outputLocale: 'fr'`)                                |
