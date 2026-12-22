---
title: Custom providers
description: Supply Scramble OpenAPI examples from a custom provider with request and response context.
---

# Custom providers

A provider returns associative rows whose keys match schema property names. Laravel's container resolves the provider class.

```php
use Hosni\Scramble\ModelExamples\ExampleContext;
use Hosni\Scramble\ModelExamples\ExampleDirection;
use Hosni\Scramble\ModelExamples\ExampleProvider;

final class ProductExamples implements ExampleProvider
{
    public function examples(ExampleContext $context): iterable
    {
        yield [
            'name' => 'Oak desk',
            'slug' => $context->direction === ExampleDirection::Request
                ? 'new-oak-desk'
                : 'oak-desk',
        ];
    }
}
```

## Register a provider

Register it in PHP:

```php
use App\Models\Product;
use Hosni\Scramble\ModelExamples;

ModelExamples::configure()
    ->useProvider(Product::class, ProductExamples::class, count: 2);
```

Or declare it on the model:

```php
use Hosni\Scramble\ModelExamples\Attributes\UseExampleProvider;

#[UseExampleProvider(ProductExamples::class, count: 2)]
class Product extends Model
{
}
```

Programmatic registration overrides model attributes. An explicit provider attribute takes precedence over a factory attribute.

## Context

`ExampleContext` exposes:

| Property | Meaning |
|---|---|
| `$model` | The Eloquent model class |
| `$count` | How many distinct rows the generator wants |
| `$direction` | `ExampleDirection::Request` or `ExampleDirection::Response` |

The generator takes up to the requested count of distinct rows. It reuses rows for the same model and direction during one export.

## Values the schema will accept

A generated value is kept only when it matches the property type and constraints:

- strings must satisfy `minLength` and `maxLength`
- integers and numbers must satisfy `minimum` and `maximum`
- enums and `const` values must match the schema
- backed enums are reduced to their scalar value

Properties that already have OpenAPI `examples` are left unchanged.
