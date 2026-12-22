---
title: Verification
description: Export a Scramble OpenAPI document and confirm that model examples appear on request and response schemas.
---

# Verification

Export the document and look for `examples` on matching properties:

```bash
php artisan scramble:export --stdout
```

A generated property looks like this:

```json
{
    "type": "string",
    "examples": ["Oak desk", "Pine desk"]
}
```

If a property already had an example from Scramble or a PHPDoc `@example` tag, that value stays in place.

## Cached docs

If you use Scramble's document cache, refresh it after enabling or reconfiguring the package.

## Local demo

This repository includes a Workbench app:

```bash
vendor/bin/testbench serve --host=127.0.0.1 --port=8000 --tries=1
```

Open [http://127.0.0.1:8000/docs/api](http://127.0.0.1:8000/docs/api) and select `POST /widgets`. The request and response schemas use examples from the widget factory state. The demo needs no migrated tables or seeded records.

## Missing examples

Check these first:

1. The schema belongs to a form request or JSON resource the package can [resolve](./model-resolution.md).
2. The model has a factory, provider, or attribute, and is not excluded.
3. The property is a scalar that accepts the generated value.
4. The property does not already define `examples`.
5. Factory generation is not failing. Enable [`strict()`](./configuration.md#strictbool-enabled--true) to surface the error.
