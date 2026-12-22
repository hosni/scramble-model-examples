---
title: Factories
description: Generate Scramble examples from Eloquent factories, documentation states, and hidden model attributes.
---

# Factories

The package service provider calls `inferFromFactories()`, so an existing model factory is used when no other source is configured.

```php
use Hosni\Scramble\ModelExamples;

ModelExamples::configure()->inferFromFactories(false);
```

Call `inferFromFactories(false)` when every model must declare a factory, provider, or attribute.

## Documentation states

Use a named factory state when the default definition is too generic or depends on related records.

```php
use Hosni\Scramble\ModelExamples\Attributes\UseFactoryExamples;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactoryExamples(state: 'forDocumentation', count: 2)]
class Product extends Model
{
    use HasFactory;
}
```

```php
public function forDocumentation(): static
{
    return $this->sequence(
        ['name' => 'Oak desk', 'slug' => 'oak-desk'],
        ['name' => 'Pine desk', 'slug' => 'pine-desk'],
    );
}
```

You can also register the state in PHP:

```php
ModelExamples::configure()
    ->useFactory(Product::class, state: 'forDocumentation', count: 2);
```

The state method must exist on your factory class. Laravel's built-in `Factory` methods such as `create()` are rejected.

## How factory rows are read

The package:

- calls `withoutParents()->count($count)->raw()`
- suppresses expansion of factory-valued attributes such as `Product::factory()`
- excludes Eloquent hidden fields from **response** examples
- keeps hidden fields available for **request** examples when the request schema accepts them

PHP inside a factory can still query the database. Avoid `for()`, database lookups, and custom side effects in documentation factories or states. Prefer fixed scalar attributes or a factory sequence for repeatable exports.

## Hidden fields

```php
class Product extends Model
{
    protected $hidden = ['internal_note'];
}
```

If `StoreProductRequest` accepts `internal_note`, the request schema can receive factory examples for that field. `ProductResource` omits the hidden attribute from the schema, so the response examples never expose it.

## When to use a provider instead

Use a [custom provider](./providers.md) when request and response examples must differ, or when the factory cannot produce documentation-safe values without touching the database.
