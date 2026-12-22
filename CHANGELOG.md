# Changelog

All notable changes to this package are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.0] - 2026-12-22

First public release.

### Added

- OpenAPI property examples for Scramble request and response schemas, generated from Eloquent factories or custom example providers.
- Laravel auto-discovery that enables factory examples on every registered Scramble API.
- Programmatic configuration through `Hosni\Scramble\ModelExamples`.
- Model attributes for factory states, custom providers, exclusions, and explicit model mapping.
- Hidden Eloquent attributes stay out of response examples and remain available for request examples.
- Existing OpenAPI examples and schema constraints keep precedence over generated values.
- Workbench demo and PHPUnit coverage for configuration and Scramble exports.

[0.1.0]: https://github.com/hosni/scramble-model-examples/releases/tag/v0.1.0
