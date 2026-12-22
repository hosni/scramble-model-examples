---
title: Configuration
description: Configure Scramble Model Examples counts, factory discovery, named APIs, exclusions, and strict mode.
---

# Configuration

Import the configuration class from the package root namespace:

```php
use Hosni\Scramble\ModelExamples;
```

Other package types live under `Hosni\Scramble\ModelExamples\...`.

## Shared configuration

```php
ModelExamples::configure()
    ->defaultCount(3)
    ->inferFromFactories()
    ->strict();
```

`configure()` with no arguments applies to the default Scramble API and every registered named API. Named APIs registered later inherit the transformer when Scramble copies the default configuration.

## Per-API configuration

Pass a generator configuration to give one API its own settings:

```php
use Dedoc\Scramble\Scramble;

ModelExamples::configure(Scramble::configure('panel'))
    ->useFactory(Product::class, state: 'forDocumentation')
    ->strict();
```

A scoped configuration does not change the shared settings used by other APIs.

## Methods

### `defaultCount(int $count)`

Sets a fixed number of examples. The default is `3`. The count must be at least `1`.

### `defaultCountBetween(int $min, int $max)`

Picks one random count in the inclusive range for each model during an export. The same count is used for that model's request and response examples.

An explicit per-model count takes precedence. A provider or factory can yield fewer distinct examples, and individual fields can have fewer usable values.

Use `defaultCount()` when you want a stable export.

### `inferFromFactories(bool $enabled = true)`

Uses a model's factory when no other source is configured. The service provider enables this by default.

### `useFactory(string $model, ?string $state = null, ?int $count = null)`

Registers a factory source for one model.

### `useProvider(string $model, string $provider, ?int $count = null)`

Registers a custom provider for one model.

### `exclude(string $model)`

Disables examples for one model.

### `strict(bool $enabled = true)`

By default, a source that throws is logged and skipped. Strict mode fails the export instead.

## Counts and reuse

During one export, the package generates rows once per model and direction, then copies matching scalar values onto every schema that resolved to that model.
