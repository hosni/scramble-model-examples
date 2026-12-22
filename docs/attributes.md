---
title: Attributes
description: Declare Scramble example sources, exclusions, and model mapping with PHP attributes.
---

# Attributes

Put these attributes on a model, form request, or JSON resource.

## `UseFactoryExamples`

Selects the model factory and an optional documentation state.

```php
use Hosni\Scramble\ModelExamples\Attributes\UseFactoryExamples;

#[UseFactoryExamples(state: 'forDocumentation', count: 2)]
class Product extends Model
{
}
```

Both arguments are optional. Without a state, the factory definition is used. Without a count, the shared default count applies.

## `UseExampleProvider`

Selects a custom [example provider](./providers.md).

```php
use Hosni\Scramble\ModelExamples\Attributes\UseExampleProvider;

#[UseExampleProvider(ProductExamples::class, count: 2)]
class Product extends Model
{
}
```

## `WithoutInferredExamples`

Excludes the model, including when PHP configuration registered a source for it.

```php
use Hosni\Scramble\ModelExamples\Attributes\WithoutInferredExamples;

#[WithoutInferredExamples]
class ApiToken extends Model
{
}
```

## `ExamplesFromModel`

Put this on a form request or JSON resource when the class name does not follow a convention the package can resolve.

```php
use App\Models\Product;
use Hosni\Scramble\ModelExamples\Attributes\ExamplesFromModel;

#[ExamplesFromModel(Product::class)]
class ProductPayload extends JsonResource
{
}
```

See [Model resolution](./model-resolution.md) for the default conventions.

## Precedence

For a given model, the package chooses a source in this order:

1. `WithoutInferredExamples` or `exclude()` — no examples
2. Programmatic `useProvider()` or `useFactory()`
3. `#[UseExampleProvider]`
4. `#[UseFactoryExamples]`
5. Factory discovery, when `inferFromFactories()` is enabled and the model defines `factory()`
