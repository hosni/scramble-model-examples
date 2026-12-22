---
title: Installation
description: Install hosni/scramble-model-examples with Composer for Laravel 12 or 13 and Scramble 0.13.32 or later.
---

# Installation

Install the package in the environment that generates your OpenAPI docs.

```bash
composer require --dev hosni/scramble-model-examples
```

Laravel discovers `ModelExamplesServiceProvider` automatically. After install, Scramble exports include factory examples for models that have a factory.

## Requirements

| Requirement | Constraint |
|---|---|
| PHP | `^8.2` |
| Laravel | `12` or `13` |
| [dedoc/scramble](https://scramble.dedoc.co/) | `^0.13.32` |
| [fakerphp/faker](https://fakerphp.github.io/) | Required to generate examples from Eloquent factories |

Laravel 12 requires PHP 8.2 or later. Laravel 13 requires PHP 8.3 or later.

## Factory examples and Faker

Composer lists Faker under `suggest`:

```json
"suggest": {
    "fakerphp/faker": "Required to generate examples from Eloquent factories."
}
```

Install Faker in any environment that builds docs from factories:

```bash
composer require --dev fakerphp/faker
```

A CI build stage can generate the OpenAPI file and copy it into an image that installs Composer dependencies with `--no-dev`.

## Disable auto-discovery

To install the transformer only on selected APIs, add the package to Composer's `dont-discover` list and configure each API yourself.

```json
"extra": {
    "laravel": {
        "dont-discover": [
            "hosni/scramble-model-examples"
        ]
    }
}
```

Then call `ModelExamples::configure()` from a service provider. See [Configuration](./configuration.md).
