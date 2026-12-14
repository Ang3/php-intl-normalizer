# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html). Until 1.0, minor versions may contain breaking changes.

## [0.2.0] - Unreleased

### Changed

- `CurrencyNormalizer`: the symbols shared by several currencies (`$`, `£`, `¥`) are invalid by default, with the
  `ambiguous` reason, instead of being read as USD, GBP and JPY; `$symbols` gives their currency for a source, and
  `CurrencyNormalizer::AMBIGUOUS_SYMBOLS` keeps their most common reading.

- Compatible with `ang3/php-normalizer` 0.2.
- The documentation presents the normalizer as a standalone library, without reference to any consumer.

## [0.1.0] - 2026-12-14

First release: `CountryNormalizer` (ISO 3166-1), `CurrencyNormalizer` (ISO 4217) and `LanguageNormalizer` (ISO 639), from
codes, symbols, aliases and names in any locale (symfony/intl).

[0.2.0]: https://github.com/Ang3/php-intl-normalizer/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/Ang3/php-intl-normalizer/releases/tag/v0.1.0
